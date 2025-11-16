This file contains an example Apache VirtualHost configuration and Windows `hosts` entry to run the project at `http://lapor-sarpras.test`.

1) Add hosts entry (run as Administrator)

    127.0.0.1    lapor-sarpras.test

2) Apache VirtualHost (add to your Apache httpd-vhosts.conf or extra vhosts file):

<VVirtualHost *:80>
    ServerName lapor-sarpras.test
    DocumentRoot "C:/xampp/htdocs/lapor-sarpras/public"
    <Directory "C:/xampp/htdocs/lapor-sarpras/public">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    ErrorLog "logs/lapor-sarpras-error.log"
    CustomLog "logs/lapor-sarpras-access.log" combined
</VirtualHost>

3) Restart Apache via XAMPP control panel.

4) Notes:
- Ensure `public/storage` is a valid junction/symlink (you already ran `php artisan storage:link`).
- If images 404, ensure Apache allows FollowSymLinks and the user account has permission to read the project files.
- If you want to use HTTPS locally, configure a self-signed cert and update the VirtualHost to listen on 443.
