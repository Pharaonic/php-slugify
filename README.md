<p align="center"><a href="https://pharaonic.dev/packages/php/slugify" target="_blank"><img src="https://raw.githubusercontent.com/Pharaonic/php-slugify/develop/docs/cover.webp"></a></p>

<p align="center">
  <a href="https://php.net" target="_blank"><img src="https://img.shields.io/static/v1?label=PHP&message=8.5&color=blue&style=flat-square" alt="PHP Version : 8.5"></a>
  <img src="https://img.shields.io/static/v1?label=License&message=MIT&color=brightgreen&style=flat-square" alt="License">
  <img src="https://github.com/Pharaonic/php-slugify/actions/workflows/build.yml/badge.svg?branch=8.5.x" alt="Build">
  <br>
  <a href="https://packagist.org/packages/pharaonic/php-slugify" target="_blank"><img src="https://img.shields.io/static/v1?label=Packagist&message=pharaonic/php-slugify&color=blue&logo=packagist&logoColor=white" alt="Source"></a>
  <a href="https://packagist.org/packages/pharaonic/php-slugify" target="_blank"><img src="https://poser.pugx.org/pharaonic/php-slugify/v" alt="Packagist Version"></a>
  <a href="https://packagist.org/packages/pharaonic/php-slugify" target="_blank"><img src="https://poser.pugx.org/pharaonic/php-slugify/downloads" alt="Packagist Downloads"></a>
</p>

<h3 align="center">Fast, framework-agnostic slug generator for PHP, Unicode-first with ASCII transliteration on demand.</h3>
<br>

## Installation

```bash
composer require pharaonic/php-slugify
```

## Usage

```php
use Pharaonic\Slugify\Slugify;

Slugify::make('Hello World');                 // hello-world
Slugify::make('مرحبا بالعالم');                // مرحبا-بالعالم
Slugify::make('Crème brûlée', '-', true);     // creme-brulee
```

## Documentation

Full documentation: [PHP Slugify Documentation](https://pharaonic.dev/packages/php/slugify).

## Support & Security

See [SUPPORT.md](SUPPORT.md) and [SECURITY.md](SECURITY.md). Contributions are welcome; see [CONTRIBUTING.md](CONTRIBUTING.md).

## License

MIT. See [LICENSE](LICENSE).
