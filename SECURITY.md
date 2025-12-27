# Security Policy

## Supported Versions

Kami saat ini mendukung versi berikut dengan security updates:

| Version | Supported          |
| ------- | ------------------ |
| 1.0.x   | :white_check_mark: |
| < 1.0   | :x:                |

## Reporting a Vulnerability

Keamanan adalah prioritas utama kami. Jika Anda menemukan kerentanan keamanan dalam Library Neverland, kami sangat menghargai laporan Anda.

### 🚨 Melaporkan Kerentanan

**JANGAN** membuat issue publik untuk kerentanan keamanan.

Silakan laporkan melalui:

1. **Email:** security@library-neverland.com
2. Atau gunakan GitHub Security Advisories

### 📋 Informasi yang Perlu Disertakan

Untuk membantu kami memahami dan mengatasi masalah dengan cepat, sertakan:

- **Deskripsi detail** tentang kerentanan
- **Langkah-langkah** untuk reproduce masalah
- **Versi** Library Neverland yang terpengaruh
- **Potensi dampak** keamanan
- **Saran perbaikan** (jika ada)

### ⏱️ Response Timeline

- **24 jam:** Konfirmasi penerimaan laporan
- **7 hari:** Analisis dan assessment awal
- **30 hari:** Target perbaikan dan release patch

### 🏆 Recognition

Kami menghargai researcher yang melaporkan kerentanan secara bertanggung jawab dengan:
- Credit di CHANGELOG dan security advisory
- Mention di Hall of Fame (jika Anda setuju)

## Security Measures

### Authentication & Authorization

- **Password Hashing:** Menggunakan bcrypt dengan 12 rounds
- **Session Security:** Secure cookies dengan HTTPS
- **CSRF Protection:** Token validation untuk semua forms
- **Rate Limiting:** Protection terhadap brute force attacks

### Database Security

- **SQL Injection Prevention:** Menggunakan Eloquent ORM dan prepared statements
- **Data Encryption:** Sensitive data di-encrypt
- **Backup:** Regular automated backups

### Input Validation

- **Server-Side Validation:** Semua input divalidasi di backend
- **Sanitization:** XSS protection melalui Laravel's escaping
- **File Upload:** Validation untuk type dan size

### Dependencies

- **Regular Updates:** Monitoring untuk security patches
- **Composer Audit:** Regular dependency scanning
- **NPM Audit:** Frontend dependency checks

## Best Practices untuk Pengguna

### Development

```env
# .env untuk development
APP_DEBUG=true
APP_ENV=local
```

### Production

```env
# .env untuk production
APP_DEBUG=false
APP_ENV=production

# Gunakan strong app key
APP_KEY=base64:your-secure-key-here

# Pastikan HTTPS
APP_URL=https://your-domain.com

# Secure session
SESSION_SECURE_COOKIE=true
SESSION_HTTP_ONLY=true
```

### File Permissions

```bash
# Linux/Mac
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

# Jangan expose .env file
chmod 600 .env
```

### Database

```sql
-- Gunakan user dengan minimal privileges
GRANT SELECT, INSERT, UPDATE, DELETE ON database.* TO 'app_user'@'localhost';

-- Jangan gunakan root untuk aplikasi
```

### Web Server

#### Nginx

```nginx
# Hide PHP version
fastcgi_hide_header X-Powered-By;

# Security headers
add_header X-Frame-Options "SAMEORIGIN";
add_header X-Content-Type-Options "nosniff";
add_header X-XSS-Protection "1; mode=block";

# Disable directory listing
autoindex off;
```

#### Apache

```apache
# .htaccess
ServerSignature Off
ServerTokens Prod

Header set X-Frame-Options "SAMEORIGIN"
Header set X-Content-Type-Options "nosniff"
Header set X-XSS-Protection "1; mode=block"
```

## Security Checklist

### Pre-Deployment

- [ ] `APP_DEBUG=false` di production
- [ ] `APP_ENV=production`
- [ ] Generate strong `APP_KEY`
- [ ] Update semua dependencies
- [ ] Remove development packages
- [ ] Configure SSL/TLS certificate
- [ ] Set secure session cookies
- [ ] Configure CORS properly
- [ ] Disable error display
- [ ] Setup logging dan monitoring

### Post-Deployment

- [ ] Test authentication flow
- [ ] Verify CSRF protection
- [ ] Check file upload restrictions
- [ ] Test rate limiting
- [ ] Verify backup automation
- [ ] Setup security monitoring
- [ ] Configure firewall rules
- [ ] Setup intrusion detection

## Known Security Considerations

### Current Implementation

1. **Session Storage:** Menggunakan database untuk session
2. **Password Policy:** Minimal 8 karakter (dapat dikonfigurasi)
3. **File Uploads:** Max 2MB untuk cover images
4. **API Rate Limiting:** Default Laravel throttle

### Planned Improvements

- [ ] Two-factor authentication (2FA)
- [ ] Password strength meter
- [ ] Login attempt monitoring
- [ ] Audit trail untuk admin actions
- [ ] IP whitelist untuk admin panel

## Resources

- [Laravel Security Documentation](https://laravel.com/docs/12.x/security)
- [OWASP Top 10](https://owasp.org/www-project-top-ten/)
- [PHP Security Guide](https://www.php.net/manual/en/security.php)

## Contact

Security Team: security@library-neverland.com

PGP Key: [Coming Soon]

---

**Last Updated:** December 17, 2024
