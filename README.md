# PHP Project Template

Template base para proyectos PHP puro, con CI/CD, TDD, Pint, PHPStan y desarrollo ágil en Windows.

## 🏗️ Estructura

- src/ → Código fuente
- public/ → Raíz web
- tests/ → Tests unitarios
- watch-lint.ps1 → Observa cambios para Pint + PHPStan
- composer.json → Scripts y dependencias
- .github/ → Workflow CI/CD

## ⚡ Desarrollo local

```bash
composer install
composer dev
```

- Servidor local: http://localhost:8000
- Tests y Pint/Stan corren automáticamente al guardar cambios

## 🚀 Despliegue producción

- Configura los secrets en GitHub:
  - FTP_HOST
  - FTP_USER
  - FTP_PASS
  - FTP_PATH
- Push a main → GitHub Actions hace Pint, PHPStan, PHPUnit y deploy

## 💡 Consejos

- Subdominio apunta a public/
- src/ no accesible por web
- Usar mocks para APIs externas durante desarrollo
