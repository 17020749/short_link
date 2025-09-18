# URL Shortener (Laravel)

Ứng dụng rút gọn URL đơn giản, viết bằng Laravel, theo Repository Design Pattern.

## Tính năng

-   Tạo short URL từ URL gốc
-   Redirect từ short URL về original URL
-   Lưu clicks, tiêu đề và expires_at
-   Giao diện đơn giản với Blade / Tailwind (tùy chỉnh)

## Cài đặt (local)

1. `composer install`
2. `cp .env.example .env` và chỉnh thông tin DB, APP_URL
3. `php artisan key:generate`
4. `php artisan migrate`
5. `npm install && npm run dev` (nếu dùng asset)
6. `php artisan serve` hoặc cấu hình Nginx

## API / Routes

-   `GET /` list url
-   `POST /shorten` - tạo
-   `GET /u/{code}` - trang show info
-   `GET /r/{code}` - redirect

## Tests

`php artisan test`

## Triển khai (tóm tắt)

## License

domain:dochoixehaiphong.com
MIT
