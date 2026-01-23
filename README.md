# ☀️ Meteo App

> Aplicación meteorológica avanzada con **PHP puro** (sin frameworks), aplicando técnicas modernas y TDD.

[![PHP Version](https://img.shields.io/badge/PHP-8.5-blue.svg)](https://www.php.net/)
[![PHPStan Level](https://img.shields.io/badge/PHPStan-level%208-brightgreen.svg)](https://phpstan.org/)
[![Code Style](https://img.shields.io/badge/code%20style-PSR--12-orange.svg)](https://www.php-fig.org/psr/psr-12/)

---

## 🎯 Objetivo del Proyecto

Este es un **proyecto de aprendizaje** diseñado para:

- ✅ Aprender **PHP moderno** (8.x) sin la "magia" de frameworks
- ✅ Aplicar **TDD** (Test-Driven Development) desde día 1
- ✅ Implementar **arquitectura limpia** en PHP puro
- ✅ Usar **herramientas profesionales** (PHPStan, Rector, Pint)
- ✅ Practicar técnicas **aplicables a código legacy**

**Este proyecto NO usa frameworks** como Laravel o Symfony. Todo está construido desde cero para entender los fundamentos.

---

## 🛠️ Stack Tecnológico

### Backend
- **PHP 8.5** - Lenguaje
- **Composer** - Autoloading PSR-4 + dependencias
- **Guzzle** - Cliente HTTP
- **DotEnv** - Variables de entorno
- **PDO** - Base de datos (sin ORM)

### Herramientas de Calidad
- **PHPUnit** - Testing (TDD obligatorio)
- **PHPStan** (nivel 8) - Análisis estático
- **Rector** - Modernización automática
- **Pint** - Formateador de código (PSR-12)

### Frontend
- **Tailwind CSS** - Framework de estilos
- **Alpine.js** - JavaScript reactivo
- **Chart.js** - Gráficas meteorológicas

### APIs Externas
- **Open-Meteo** - Datos meteorológicos (sin API key)
- **Open-Meteo Geocoding** - Búsqueda de ubicaciones

---

## 📁 Estructura del Proyecto

```
meteoapp/
├── public/              # DocumentRoot (lo único público)
│   └── index.php       # Front Controller
│
├── src/                 # Código fuente (PSR-4: App\)
│   ├── Core/           # Router, Request, Response, View
│   ├── Controllers/    # Lógica HTTP
│   ├── Services/       # Lógica de negocio
│   ├── Providers/      # Proveedores de APIs externas
│   ├── Database/       # PDO wrapper
│   └── Helpers/        # Funciones helper
│
├── tests/               # Tests (PSR-4: Tests\)
│   ├── Unit/           # Tests unitarios
│   └── Feature/        # Tests de integración
│
├── views/               # Templates PHP
├── config/              # Configuración
├── storage/             # Cache y logs
├── sql/                 # Migrations SQL manuales
│
├── .env                 # Variables de entorno (NO subir a Git)
├── composer.json        # Dependencias y scripts
├── phpunit.xml          # Configuración PHPUnit
├── phpstan.neon         # Configuración PHPStan
├── pint.json            # Configuración Pint
└── rector.php           # Configuración Rector
```

---

## 🚀 Instalación

### Requisitos
- PHP >= 8.0
- Composer
- MySQL 8.0+
- Servidor web (Apache/Nginx) o `php -S`

### Pasos

1. **Clonar el repositorio**
```bash
git clone https://github.com/tu-usuario/meteoapp.git
cd meteoapp
```

2. **Instalar dependencias**
```bash
composer install
```

3. **Configurar entorno**
```bash
cp .env.example .env
# Editar .env con tus credenciales
```

4. **Crear base de datos**
```sql
CREATE DATABASE meteo_app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

5. **Ejecutar migraciones** (cuando estén disponibles)
```bash
# Las migraciones están en sql/schema.sql
mysql -u root -p meteo_app < sql/schema.sql
```

6. **Levantar servidor**
```bash
php -S localhost:8000 -t public
```

7. **Abrir en navegador**
```
http://localhost:8000
```

---

## 🧪 Testing (TDD)

Este proyecto sigue **TDD estrictamente**. Todo código nuevo debe tener tests ANTES de implementarse.

### Ejecutar tests
```bash
# Todos los tests
composer test

# Con coverage HTML
composer test:coverage
# Ver en: coverage/index.html
```

### Ciclo TDD
```
1. RED    → Escribir test que falla
2. GREEN  → Código mínimo para pasar
3. REFACTOR → Mejorar código
```

---

## 🔍 Calidad de Código

### Análisis estático (PHPStan nivel 8)
```bash
composer stan
```

### Formatear código (PSR-12)
```bash
composer pint
```

### Verificar formato sin modificar
```bash
composer pint:test
```

### Modernizar código (Rector)
```bash
# Preview cambios
composer rector

# Aplicar cambios
composer rector:fix
```

### Verificar todo de una vez
```bash
composer check
# Ejecuta: pint:test + stan + test
```

---

## 📚 Documentación

- **[CLAUDE.md](CLAUDE.md)** - Contexto general del proyecto y metodología
- **[AGENTS.md](AGENTS.md)** - Guía técnica con ejemplos de código
- **[LEGACY-GUIDE.md](LEGACY-GUIDE.md)** - Cómo aplicar estas técnicas a código legacy

---

## 🎓 Técnicas Aprendidas

Este proyecto implementa:

1. ✅ **Autoloading PSR-4** - Sin requires manuales
2. ✅ **Front Controller** - Punto de entrada único
3. ✅ **Router personalizado** - Sin frameworks
4. ✅ **PDO con prepared statements** - Seguridad SQL
5. ✅ **Dependency Injection manual** - Sin contenedores mágicos
6. ✅ **MVC manual** - Separación de responsabilidades
7. ✅ **Environment variables** - Configuración segura
8. ✅ **Type hints estrictos** - PHP 8+
9. ✅ **TDD** - Tests antes que código
10. ✅ **Herramientas profesionales** - PHPStan, Pint, Rector

Todas estas técnicas son **aplicables a código legacy** (ver LEGACY-GUIDE.md).

---

## 🌐 Funcionalidades

- [x] Búsqueda de ciudades por nombre
- [x] Datos meteorológicos actuales
- [ ] Previsión extendida (7 días)
- [ ] Gráficas de temperatura
- [ ] Radar meteorológico
- [ ] Histórico de datos
- [ ] Ubicaciones favoritas
- [ ] Alertas meteorológicas
- [ ] Comparativa de múltiples fuentes

---

## 🔧 Scripts de Composer

```json
{
    "scripts": {
        "test": "phpunit",
        "test:coverage": "phpunit --coverage-html coverage",
        "stan": "phpstan analyse src tests --level=8",
        "rector": "rector process src --dry-run",
        "rector:fix": "rector process src",
        "pint": "pint",
        "pint:test": "pint --test",
        "check": ["@pint:test", "@stan", "@test"]
    }
}
```

---

## 📊 Estado del Proyecto

**Fase actual:** FASE 1 - Fundamentos (en progreso)

- [x] Setup inicial
- [x] Estructura PSR-4
- [x] Herramientas de calidad configuradas
- [ ] Router con TDD
- [ ] Front Controller
- [ ] Sistema de vistas
- [ ] Integración API

Ver roadmap completo en [CLAUDE.md](CLAUDE.md).

---

## 🤝 Contribuir

Este es un proyecto de aprendizaje personal, pero las sugerencias son bienvenidas:

1. Fork el proyecto
2. Crea una rama (`git checkout -b feature/nueva-funcionalidad`)
3. **Escribe tests primero** (TDD obligatorio)
4. Implementa la funcionalidad
5. Ejecuta `composer check` (debe pasar)
6. Commit (`git commit -m 'feat: add nueva funcionalidad'`)
7. Push (`git push origin feature/nueva-funcionalidad`)
8. Abre un Pull Request

---

## 📝 Convenciones de Código

- **PSR-12** - Estilo de código
- **PSR-4** - Autoloading
- **Type hints estrictos** en TODOS los métodos
- `declare(strict_types=1)` en TODOS los archivos PHP
- PHPStan nivel 8 sin errores
- 100% coverage en código crítico

---

## 📄 Licencia

Este proyecto es de código abierto bajo licencia MIT.

---

## 👨‍💻 Autor

Proyecto de aprendizaje personal.

**Objetivo:** Dominar PHP moderno y aplicar técnicas profesionales a código legacy.

---

## 🙏 Agradecimientos

- **Open-Meteo** - API meteorológica gratuita
- **Comunidad PHP** - Por las herramientas de calidad
- **Claude (Anthropic)** - Por asistencia en el desarrollo

---

## 📞 Recursos

- [Documentación PHP](https://www.php.net/manual/es/)
- [PSR-4 Autoloading](https://www.php-fig.org/psr/psr-4/)
- [PSR-12 Coding Style](https://www.php-fig.org/psr/psr-12/)
- [PHPUnit Documentation](https://phpunit.de/documentation.html)
- [PHPStan](https://phpstan.org/)
- [Open-Meteo API](https://open-meteo.com/en/docs)

---

**¿Preguntas?** Lee [CLAUDE.md](CLAUDE.md) para contexto completo o [LEGACY-GUIDE.md](LEGACY-GUIDE.md) para aplicar técnicas a tu código legacy.
