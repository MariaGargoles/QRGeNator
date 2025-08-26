# 📱 QRGeNator — Generador de Códigos QR

QRGeNator es una aplicación web desarrollada en **PHP + TailwindCSS** que permite generar códigos QR personalizados a partir de una URL.  
Puedes elegir los colores, añadir un logotipo opcional y descargar el resultado en formato PNG.

Diseñado siguiendo **patrones responsive** y **buenas prácticas de UX/UI**, para asegurar una experiencia óptima en cualquier dispositivo.

---

## ✨ Funcionalidades

- 🔗 Generar un QR a partir de cualquier **URL**.
- 🎨 Personalizar **color del QR** y **color de fondo**.
- 🖼️ Subir un **logotipo opcional** para incrustar en el centro.
- 💾 Descargar el QR generado como **imagen PNG**.
- 📱 Interfaz moderna, responsive y accesible, pensada con UX/UI.

---

## 🚀 Cómo usarlo

1. Ingresa la **URL de destino** (ej: `https://github.com/MariaGargoles/QRGeNator`).
2. (Opcional) Selecciona una imagen cuadrada para usar como logotipo.
3. Elige el **color del QR** y el **color de fondo**.
4. Haz clic en **Generate QR**.
5. Descarga tu código QR con el botón disponible.

---

## 🖼️ Campos explicados

- **Destination URL** → Dirección web a la que llevará el QR.
- **Image (logo opcional)** → PNG/JPG/WEBP (ideal cuadrado 256×256 px).
- **QR Code Color** → Color de las celdas del QR.
- **Background Color** → Color de fondo.

---

<div align="center">

<img width="1607" height="1075" alt="imagen" src="https://github.com/user-attachments/assets/41781c94-54c0-4040-91be-b7631cc08b8d" />
<br>
<br>

  
<img width="504" height="504" alt="qr" src="https://github.com/user-attachments/assets/27e19268-100b-4514-8e96-0f299220b89e" />


</div>

---

## ⚙️ Requisitos

- PHP **8.1+**
- Extensión **GD** habilitada en `php.ini`
- Composer instalado para dependencias
- Navegador moderno con soporte **HTML5**

---

## 📦 Instalación local

```bash
# Clonar el repositorio
git clone https://github.com/MariaGargoles/QRGeNator.git
cd QRGeNator

# Instalar dependencias PHP
composer install

# Iniciar servidor local
php -S localhost:8000
```


