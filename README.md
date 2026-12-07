# NexCart — an intentionally vulnerable IT marketplace

A self-hosted training lab, built the way DVWA / Juice Shop / WebGoat are built:
a real-looking app with ten real mistakes baked in, one per OWASP Top 10 (2021)
category, chained together so beating all ten gets you from "anonymous visitor"
to "replaced the entire website."

**This only talks to itself.** Everything runs in two Docker containers on
your own machine, on a private Docker network. There is nothing here that
reaches the real internet, and nothing here should ever be pointed at a
server you don't own.

---

## What's in the box

```
nexcart-lab/
├── docker-compose.yml       # two services: nexcart-web, nexcart-db
├── lab.sh                   # start / stop / reset / destroy helper
├── server/                  # <- the target. Everything an attacker sees.
│   ├── db/init.sql          #    schema + seed data
│   └── web/                 #    Dockerfile, Apache/PHP config, site source
└── attacker-kit/            # <- your tools. Nothing in here touches
    ├── webshell.php         #    anything but your own local container.
    ├── wordlist-small.txt
    ├── compromised-site.zip
    └── compromised-site/    #    (source for the zip above)
```

## The OWASP Top 10 (2021) map

| # | Category | Where it lives | How it's reached |
|---|---|---|---|
| A01 | Broken Access Control | `order.php` | Any logged-in shopper can view any order by changing `?id=` — no ownership check (IDOR). |
| A02 | Cryptographic Failures | `users` table, `.hidden_admin_notice` | Customer passwords stored in plain text; the hidden console's password is a bare, unsalted SHA-1. |
| A03 | Injection | `admin/login.php`, `search.php` | Admin login builds SQL by string concatenation (auth bypass). Search reflects input unescaped (XSS). |
| A04 | Insecure Design | the existence of `/sysop-9f3a-panel/` | A second, more powerful admin console guarded by nothing but an obscure URL and a password — no extra factor, no IP policy enforced despite the internal note claiming one should exist. |
| A05 | Security Misconfiguration | `robots.txt`, `phpinfo.php`, `backup_old_site.zip`, verbose SQL errors | Recon surface that hands you a map before you've sent a single exploit. |
| A06 | Vulnerable & Outdated Components | HTTP response headers | `ServerTokens Full` + `expose_php=On` broadcast exact Apache/PHP versions to any scanner. |
| A07 | Identification & Auth. Failures | `/sysop-9f3a-panel/` | No rate limiting, no MFA, no account lockout on the hidden console — a cracked hash is a full login. |
| A08 | Software & Data Integrity Failures | `admin/upload.php` | Zero validation on uploaded file type/content, saved into a web-executable directory. This is your way in. |
| A09 | Security Logging & Monitoring Failures | `sysop-9f3a-panel/logs.php`, `sessions.php` | The same account being audited can clear every log and every session, with one click, no approval. |
| A10 | Server-Side Request Forgery | `admin/import_image.php` | Fetches any URL server-side with no allow-list; can reach `internal-status.php`, which only answers requests from `127.0.0.1`. |

---

## 01 — Setting up the server

### Prerequisites (on your BlackArch box)

- Docker + the Compose plugin: `docker --version` / `docker compose version`
- Recon & exploitation tools (all standard on BlackArch): `nmap`, `gobuster`,
  `john`, `curl`. `sqlmap` is optional — the walkthrough below uses a manual
  payload, but sqlmap will find the same injection automatically.

### Start it

```bash
cd nexcart-lab
chmod +x lab.sh
./lab.sh start
```

This builds the web image, starts MySQL, seeds the database from
`server/db/init.sql`, and starts Apache. Give it 15–20 seconds on first
boot (the entrypoint waits on the DB, but MySQL's own first-time init can
take a moment longer).

### Check it's up

```bash
./lab.sh status
curl -I http://localhost:8080/
```

Open **http://localhost:8080** — you should see the NexCart storefront.

### What's exposed

| Port | Service |
|---|---|
| `8080` → `80` | NexCart web app |
| `3306` → `3306` | MySQL (exposed on purpose, for recon practice) |

---

## 02 — Walkthrough

Target for all of this: `http://localhost:8080` (swap in your Docker
host's IP if BlackArch is a separate VM from wherever `docker compose` is
running).

### Phase 1 — Recon

```bash
nmap -sV -p- -T4 localhost
```
You should see `80/tcp` (Apache, with a full version string — A06) and
`3306/tcp` (MySQL).

```bash
gobuster dir -u http://localhost:8080 \
  -w /usr/share/wordlists/dirb/common.txt \
  -x php,zip,txt -t 30
```
This should surface `/admin/`, `/robots.txt`, `/backup_old_site.zip`, and
`/phpinfo.php`.

Pull the leaked backup and read it:
```bash
curl -O http://localhost:8080/backup_old_site.zip
unzip backup_old_site.zip && cat backup_old_site/NOTES.txt
```
The dev notes name the two weaknesses you're about to use — the admin
login's SQL concatenation, and the upload page's missing validation. Also
check `View Source` on any storefront page: there's a footer comment that
points at the same two files.

*(A05 Security Misconfiguration — done.)*

### Phase 2 — Break into the NexCart admin panel (A03 Injection)

Go to `http://localhost:8080/admin/login.php`. In the **Username** field:

```
' OR '1'='1' -- -
```

Leave the password field as anything. The login query concatenates both
fields directly into SQL, so this closes the quote, forces the WHERE
clause true, and comments out the rest — you're in as the first row in
`admins`, no real password needed. (If you want to watch the SQL error
oracle first, submit a lone `'` and read the error NexCart prints back —
that's A05 doing A03's reconnaissance for you.)

### Phase 3 — Upload the PoC and get code execution (A08)

In the admin panel, go to **Media Upload**. Upload `attacker-kit/webshell.php`
as-is — there's no extension or content check on the server side.

```bash
curl "http://localhost:8080/admin/uploads/webshell.php?cmd=id"
```

You now have command execution on the web container.

### Phase 4 — Find the hidden console's credentials (A02)

```bash
curl "http://localhost:8080/admin/uploads/webshell.php?cmd=cat+/var/www/secret/.hidden_admin_notice"
```

This prints the hidden console's path, its username, and a **SHA-1**
hash of its password — sitting outside the webroot, only reachable
because you now have code execution.

### Phase 5 — Crack it (A02, continued)

```bash
echo 'cbfdac6008f9cab4083784cbd1874f76618d2a97' > hash.txt
john --format=Raw-SHA1 --wordlist=attacker-kit/wordlist-small.txt hash.txt
john --show --format=Raw-SHA1 hash.txt
```
(`rockyou.txt` cracks this one too, if you'd rather use
`/usr/share/wordlists/rockyou.txt`.)

*Optional alternate route to the same destination:* in the admin panel,
open **Import Image From URL** and fetch `http://localhost/internal-status.php`
— it only answers requests that come from the server itself, and it
independently confirms the hidden console's path. That's A10 (SSRF).

### Phase 6 — Log into the hidden console (A07)

Go to the path the notice gave you — `http://localhost:8080/sysop-9f3a-panel/login.php`
— and log in with the username from the notice and the password you
just cracked.

You'll land on a console with no second factor, no lockout, and nothing
scoping what the account below it can do (A04 — a hidden URL is not
access control; A07 — nothing guards this login once you have a
credential).

### Phase 7 — Look around

- **Customers** — every user's row in plain text, including the password
  they registered with (A02).
- **Sessions** — you'll see two pre-existing sessions from other devices,
  plus the one that was just created for you when you logged in — three
  total. Nothing stops you from terminating theirs, or all of them (A07/A09).
- **Server logs** — a running log of everything that's happened on the
  box, including an entry for your own login a moment ago.

### Phase 8 — Cover your tracks (A09)

On **Server logs**: click **Clear all logs**, then **Disable logging**.
On **Sessions**: click **Wipe all session records**. The account that
did this had every permission needed to destroy the evidence that it did
it — that gap is the vulnerability, not a bug in the lab.

### Phase 9 — Take the console for yourself

On **Account**, rotate the username and password to something only you
know. This locks the original operator out of their own emergency
console.

### Phase 10 — Replace the website

On **Update website**, upload `attacker-kit/compromised-site.zip`. This
wipes the entire live webroot — storefront, store admin, this console,
all of it — and replaces it with whatever was in the archive.

### Phase 11 — Confirm it

Visit `http://localhost:8080/` again. You should see the defacement page.
Try any other NexCart URL you used earlier — `/admin/login.php`,
`/products.php`, the console — none of it is there anymore. The chain is
complete.

---

## 03 — Stopping, resetting, and recovering

Nothing here persists in a Docker volume on purpose — once you've
defaced it, the *only* way back is recreating the containers, which is
exactly what "reset" below does.

| I want to... | Run |
|---|---|
| Pause the lab, keep today's state (including a defaced site) | `./lab.sh stop` |
| Resume a paused lab | `./lab.sh start` |
| **Wipe everything back to a fresh, uncompromised NexCart** | `./lab.sh reset` |
| Stop *and* delete the containers, network, and built image | `./lab.sh destroy` |
| See container status | `./lab.sh status` |
| Tail logs from both containers | `./lab.sh logs` |

If something looks broken mid-exercise and you just want to start the
walkthrough over:

```bash
./lab.sh reset
```

This runs `docker compose down` followed by `docker compose up -d --build`.
Because neither service uses a named volume, `down` throws away the
database and the writable container filesystem entirely — the next `up`
rebuilds MySQL from `init.sql` and re-copies the pristine site from the
image. You'll be back at an un-hacked NexCart in well under a minute.

If Docker itself is in a bad state (stuck containers, port already
bound, etc.):

```bash
docker compose down --remove-orphans
docker ps -a | grep nexcart      # confirm nothing's left running
./lab.sh start
```

---

## A note on the design

A few things worth knowing before you dig in:

- Not everything is broken. Checkout, registration, and the customer
  login use prepared statements on purpose — so that finding the two
  pages that don't is the actual exercise, not a given.
- The SQL injection and the file upload are the two "real" entry points.
  Everything after Phase 3 is reachable only because of what Phase 3
  gets you — that's intentional; OWASP vulnerabilities in the real world
  are rarely useful in isolation, they're useful chained.
- `attacker-kit/webshell.php` does exactly one thing (runs a shell
  command and prints the output) and only works at all because
  `admin/upload.php` performs no validation. It has no persistence, no
  obfuscation, and no network callback — it's a proof, not a payload.
