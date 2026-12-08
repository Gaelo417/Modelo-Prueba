# Práctica CI/CD — Analizador de URLs

Proyecto de práctica para replicar el flujo de la práctica T4: ramas, Pull Requests,
pruebas automatizadas y un Workflow de GitHub Actions que corre el CI.

No usa Laravel (para que arranque rápido), pero ejercita exactamente las mismas
habilidades: escribir pruebas, abrir PRs y ver los checks del CI en verde/rojo.

## Qué trae

- `src/UrlAnalyzer.php` — el analizador de URLs (la "funcionalidad").
- `tests/UrlAnalyzerTest.php` — las pruebas con PHPUnit.
- `.github/workflows/ci.yml` — el Workflow que corre las pruebas en cada push y Pull Request.
- `composer.json` / `phpunit.xml` — configuración.

## 1. Probar en tu computadora

Con PHP y Composer instalados (ya los tienes con Herd):

```
composer install
./vendor/bin/phpunit
```

Deberías ver todas las pruebas en verde.

## 2. Subirlo a TU propio repositorio de GitHub

1. En GitHub, arriba a la derecha: **+ → New repository**.
2. Ponle un nombre (ej. `practica-cicd`), déjalo **Public**, y **NO** marques "Add a README"
   (ya traes uno). Dale **Create repository**.
3. GitHub te muestra unos comandos. Usa estos, desde la carpeta del proyecto:

```
git init
git add .
git commit -m "primer commit: proyecto de practica CI/CD"
git branch -M main
git remote add origin https://github.com/TU-USUARIO/practica-cicd.git
git push -u origin main
```

Apenas subas, entra a la pestaña **Actions** del repo: vas a ver el Workflow corriendo solo.

## 3. Practicar el flujo completo (como la práctica real)

### Crear la rama de desarrollo y la del equipo
```
git checkout -b develop
git push -u origin develop

git checkout -b equipo-1
git push -u origin equipo-1
```

### Crear tu rama individual y agregar una prueba tuya
```
git checkout -b equipo-1-TUMATRICULA
```

Abre `tests/UrlAnalyzerTest.php` y agrega un método propio al final de la clase, por ejemplo:

```php
public function test_TUMATRICULA_acortador_se_detecta(): void
{
    $result = $this->analyzer->inspect('http://bit.ly/abc');
    $this->assertContains('Acortador de URL detectado', $result['indicators']);
}
```

Pruébalo:
```
./vendor/bin/phpunit
```

Súbelo:
```
git add tests/
git commit -m "test: caso de TUMATRICULA (acortador)"
git push origin equipo-1-TUMATRICULA
```

### Abrir el Pull Request
En GitHub, abre un Pull Request de `equipo-1-TUMATRICULA` → `equipo-1`.
En la pestaña **Checks** del PR vas a ver el Workflow corriendo las pruebas:
verde = pasa, rojo = falla. Eso es el CI en acción.

## 4. (Opcional) Exigir que el CI pase antes de fusionar

Para que un PR NO se pueda fusionar si las pruebas fallan:
1. Repo → **Settings → Branches → Add branch ruleset** (o "Add rule").
2. Pon la rama (ej. `equipo-1`) y marca **"Require status checks to pass before merging"**.
3. Selecciona el check `Correr pruebas`.

Así replicas las "protecciones de rama" de la práctica real.

## Experimento sugerido

Rompe una prueba a propósito (cámbiale un valor esperado), súbela en un PR, y mira
cómo el check sale **rojo**. Luego corrígela y mira cómo se pone **verde**. Ese es
el corazón de la Integración Continua.
