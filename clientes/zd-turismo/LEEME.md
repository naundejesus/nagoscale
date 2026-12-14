# ZD Turismo · Cabañas frente al mar (Coveñas)

Instalación propia de la plataforma, con su subdominio y su base de datos.
Usa el mismo código que el resto; solo cambian estos archivos.

## Qué hay aquí

- `config.sample.php`: marca, colores, fin de semana (vie, sáb y dom), administrador único y textos de la portada.
- `img/portada.jpg`: foto de fondo de la portada (cabaña frente al mar, generada con IA en Replicate). La foto real de la playa está en `fotos/playa-kioscos.jpg`.
- `img/portada-video.mp4`: video de la playa (34 s, comprimido para web).
- `img/galeria-*.jpg`: las tres fotos junto al video (habitación, restaurante y pescado frito).
- `img/cat-*.jpg`: fotos de las tarjetas "Elige tu estadía" (cabaña, apartamento, alojamiento).
- `img/dest-*.jpg`: fotos de "Qué hacer cerca" (playas, islas, manglar y Tolú; generadas con IA en Replicate).
- `fotos/`: las fotos retocadas, para subirlas a cada cabaña desde el panel.

## Instalar

1. Crear el subdominio y una base de datos MySQL nueva en Hostinger.
2. Importar `db/schema.sql` en esa base (en una instalación nueva no se corren las migraciones).
3. Subir el código y copiar `clientes/zd-turismo/img/*` a `assets/img/`.
4. Copiar `clientes/zd-turismo/config.sample.php` como `config.php` en la raíz y completar la base de datos (la contraseña se escribe solo en el servidor).
5. Entrar a `/register.php` y crear la cuenta del administrador. Después de esa primera cuenta, el registro queda cerrado.
6. Activar SSL.
7. En el panel: crear cada cabaña, apartamento o alojamiento con su tipo, precios entre semana y de fin de semana,
   personas incluidas, valor por persona adicional, y agregar las temporadas altas.

La carpeta `clientes/` no debe quedar pública; tiene un `.htaccess` que la bloquea.
