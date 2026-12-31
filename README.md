# AppPersona security
 
How AppPersona protects data and its server.
 
| What we do | See |
|---|---|
| IP addresses are turned into keyed hashes (HMAC-SHA256). | [ip-hashing.php](ip-hashing.php) |
| Emails are encrypted (AES-256-GCM) and masked for display. | [email-encryption.php](email-encryption.php) |
| Accounts are found by a keyed hash of the email. | [email-index.php](email-index.php) |
| HTTPS connections must present Cloudflare's client certificate. | [cloudflare-mtls.conf](cloudflare-mtls.conf) |
| The firewall opens HTTPS only to Cloudflare's address ranges. | [firewall.sh](firewall.sh) |
| Passwords are stored only as salted hashes. | [password-hashing.php](password-hashing.php) |
 
These are excerpts from production, with the sync date noted in each file. The AppPersona platform itself is closed source.
 
Found a security issue? Please report it through our [contact page](https://apppersona.com/contact/), not a public issue.
 
These excerpts are published for transparency only. All rights reserved.
 
