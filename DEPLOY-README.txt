# naturepreserve

Nature's Preserve Landscaping uses PHP 8.2+, OpenSSL, fileinfo and Apache-compatible rewrite rules. Serve the site at the domain root. Run composer install --no-dev --optimize-autoloader when building from Git. Production ZIPs include vendor and omit Git metadata, editor settings, reports and lead data.

## SMTP

Set NP_SMTP_PASSWORD in the PHP environment or create np-smtp-password.txt alongside public_html, one directory above the site root. Use a single line with only the mailbox password, no quotes or BOM, readable only by the hosting account and PHP (normally 600). Never place the password inside public_html. The environment variable takes priority.

The three forms use smtp.hostinger.com on port 465 with implicit TLS. The mailbox info@naturespreservelandscaping.com authenticates, sends and receives. Customer email is used for Reply-To when present. Photos stay private.

Keep uploads and submissions writable by PHP and blocked to HTTP. Preserve their contents during updates. A successful request means a lead was saved, even when SMTP fails. Review submissions/mail-errors.log by reference and follow up on saved leads manually. There is no automatic resend. Verify all three forms and inbox receipt on production after approval. Keep GTM configuration separate.
