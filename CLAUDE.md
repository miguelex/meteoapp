# CLAUDE.md - Documentación del Proyecto Meteorológico

> **Propósito:** Contexto completo del proyecto para conversaciones con Claude web.

---

## 📋 RESUMEN EJECUTIVO

**Proyecto:** Aplicación meteorológica con PHP puro (sin frameworks)  
**Objetivo:** Aprender técnicas modernas aplicables a código legacy  
**Metodología:** TDD (Test-Driven Development)  
**Stack:** PHP 8.5 + Composer + Herramientas profesionales  

---

## 🎯 CONTEXTO DEL DESARROLLADOR

- Trabaja con **código legacy PHP sin frameworks**
- Busca aprender **técnicas modernas aplicables a su trabajo**
- Quiere entender **fundamentos** sin "magia" de frameworks
- Interesado en **TDD, arquitectura limpia y herramientas de calidad**

---

## 🛠️ STACK TECNOLÓGICO

### Backend
- **PHP 8.5** (puro, sin frameworks)
- **Composer** (solo autoloading + librerías)
- **Guzzle** (cliente HTTP)
- **DotEnv** (variables de entorno)
- **PDO nativo** (sin ORM)

### Herramientas de Calidad
- **PHPUnit** - Testing (TDD)
- **PHPStan** (nivel 8) - Análisis estático
- **Rector** - Modernización automática
- **Pint** - Formateador (PSR-12)

### Frontend
- **Tailwind CSS** - Estilos
- **Alpine.js** - Interactividad
- **Chart.js** - Gráficas

---

## 🏗️ ARQUITECTURA

```
public/index.php (Front Controller)
    ↓
Router → Controller → Service → Provider → API
    ↓           ↓
  View      Database (PDO)
```

### Estructura de carpetas:
```
src/
├── Core/          # Router, Request, Response, View
├── Controllers/   # Lógica HTTP
├── Services/      # Lógica de negocio
├── Providers/     # APIs externas
├── Database/      # PDO wrapper
└── Helpers/       # Funciones helper

tests/
├── Unit/          # Tests unitarios
└── Feature/       # Tests de integración
```

---

## 📅 ESTADO ACTUAL

**FASE 1:** Setup inicial ✅
- [x] Estructura PSR-4
- [x] Composer configurado
- [x] Herramientas instaladas
- [ ] Router con TDD (siguiente paso)

---

## 🧪 METODOLOGÍA TDD

```
RED → GREEN → REFACTOR

1. Escribir test (falla)
2. Código mínimo (pasa)
3. Refactorizar (mejora)
```

**Comandos:**
```bash
composer test        # Ejecutar tests
composer stan        # Análisis estático
composer pint        # Formatear
composer check       # Todo junto
```

---

## 🔌 APIs

**Open-Meteo** (sin API key)
- Forecast: https://api.open-meteo.com/v1/forecast
- Geocoding: https://geocoding-api.open-meteo.com/v1/search
- Límite: 10,000 requests/día

---

## 💾 BASE DE DATOS

```sql
locations       # Ubicaciones guardadas
weather_cache   # Cache de API calls
```

PDO con prepared statements (sin ORM).

---

## 🎓 TÉCNICAS APLICABLES A LEGACY

1. **Autoloading PSR-4** → Eliminar requires
2. **Front Controller** → Centralizar entrada
3. **PDO preparado** → vs mysql_query
4. **Dependency Injection** → Sin globals
5. **Separación de responsabilidades** → MVC
6. **Testing** → Refactoring seguro
7. **Environment variables** → Configuración
8. **Type hints PHP 8** → Código claro
9. **Herramientas de calidad** → PHPStan, Pint
10. **Frontend moderno** → Alpine.js compatible

---

## 📝 CONFIGURACIÓN CLAVE

### .env
```env
APP_DEBUG=true
DB_HOST=127.0.0.1
DB_NAME=meteo_app
DB_USER=root
DB_PASS=root
```

### composer.json (scripts)
```json
"scripts": {
    "test": "phpunit",
    "stan": "phpstan analyse --level=8",
    "pint": "pint",
    "check": ["@pint:test", "@stan", "@test"]
}
```

---

## 💡 PRINCIPIOS

- **TDD primero** - Tests antes que código
- **KISS** - Mantenerlo simple
- **Sin magia** - Entender cada línea
- **Type hints estrictos** - PHP 8+
- **PSR-12** - Estándar de código

---

## 📞 PRÓXIMO PASO

**Router con TDD:**
1. Escribir RouterTest.php
2. Implementar Router.php
3. Front Controller en public/index.php
4. "Hola Mundo" funcionando con tests ✅

---

**Ver AGENTS.md para ejemplos de código detallados.**
**Ver LEGACY-GUIDE.md para aplicación a código legacy.**

---

**Última actualización:** Setup inicial completado  
**Bloqueadores:** Ninguno
