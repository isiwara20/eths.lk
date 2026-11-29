<?php
/**
 * Email Configuration
 *
 * Sends emails for ETHS.LK (Eastern Trading House (Pvt) Ltd)
 *
 * NOTE: When running on cPanel (production), use 'localhost' as MAIL_HOST
 * since the mail server is on the same server. This avoids DNS/SSL issues.
 * If sending from external server, use 'eths.lk' or 'mail.eths.lk'
 */

define('MAIL_HOST', 'localhost');
define('MAIL_PORT', 587);
define('MAIL_USERNAME', 'etnpvt@gmail.com');
define('MAIL_PASSWORD', '');
define('MAIL_FROM_EMAIL', 'etnpvt@gmail.com');
define('MAIL_FROM_NAME', 'ETHS.LK');
define('MAIL_ENCRYPTION', ''); // Empty = auto-detect (SMTPAutoTLS will try TLS if available)
