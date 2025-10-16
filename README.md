# Text-to-Speech Translator Web App

A Laravel + MySQL web app for translating English text to multiple languages, generating speech audio, and playing/downloading results. Features include history, voice settings, error handling, and a modern Bootstrap UI.

## Features
- Enter English text, select target language (Spanish, French, German, Chinese, Arabic)
- Translate and generate speech audio (TTS)
- Play audio in browser, download MP3
- Change voice, pitch, speed
- View history of translations/speeches
- Error handling and logging
- Storage cleanup command

## Setup
1. **Clone the repo**
	```powershell
	git clone https://github.com/<your-username>/<your-repo>.git
	cd <your-repo>/tts-app
	```
2. **Install dependencies**
	```powershell
	composer install
	npm install
	npm run dev
	```
3. **Environment**
	- Copy `.env.example` to `.env`
	- Set DB credentials and TTS/Translate API keys:
	  ```text
	  DB_DATABASE=tts_db
	  DB_USERNAME=your_db_user
	  DB_PASSWORD=your_db_pass
	  TTS_PROVIDER=google
	  GOOGLE_PROJECT_ID=your-google-project-id
	  GOOGLE_TTS_KEY_JSON_PATH=C:\path\to\google-key.json
	  TRANSLATE_API_KEY=...
	  ```
	- Generate app key:
	  ```powershell
	  php artisan key:generate
	  ```
4. **Migrate database**
	```powershell
	php artisan migrate
	```
5. **Storage link**
	```powershell
	php artisan storage:link
	```
6. **Run the app**
	```powershell
	php artisan serve
	```
	Visit [http://localhost:8000](http://localhost:8000)

## Queue & Cleanup
- To process TTS jobs in background:
  ```powershell
  php artisan queue:work
  ```
- To clean up old audio files:
  ```powershell
  php artisan tts:cleanup-old-files --days=7
  ```

## Testing
- Run unit and feature tests:
  ```powershell
  php artisan test
  ```

## Deployment
1. **Push to GitHub**
	- Initialize git (if not already):
	  ```powershell
	  git init
	  git remote add origin https://github.com/<your-username>/<your-repo>.git
	  git add .
	  git commit -m "Initial commit"
	  git push -u origin main
	  ```
2. **Configure server**
	- Set up PHP, Composer, Node.js, MySQL
	- Clone repo, set up `.env`, run migrations, storage link, build assets
	- Configure web server (Apache/Nginx) to serve `public/`
	- Set up queue worker and scheduler for cleanup

## CI/CD (optional)
- Add `.github/workflows/laravel.yml` for automated tests/deploys

## Notes
- Never commit API keys or secrets
- For production, use HTTPS and secure storage
- For heavy usage, consider S3/CDN for audio files

---

For questions or improvements, open an issue or pull request!
<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
