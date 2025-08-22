# Digital Zero SURL - Colaboración

Repositorio de colaboración para el proyecto Digital Zero SURL, una plataforma de acortamiento de URLs con funcionalidades avanzadas.

## 🚀 Características Principales

- **Acortamiento de URLs**: Convierte URLs largas en enlaces cortos y manejables
- **Estadísticas en tiempo real**: Seguimiento de clics y análisis de tráfico
- **Personalización**: URLs personalizadas y códigos QR
- **API RESTful**: Integración sencilla con otras aplicaciones
- **Dashboard intuitivo**: Interfaz amigable para gestionar tus enlaces

## 🛠️ Tecnologías Utilizadas

- **Backend**: Node.js, Express.js
- **Frontend**: React.js, Tailwind CSS
- **Base de Datos**: MongoDB/Mongoose
- **Autenticación**: JWT (JSON Web Tokens)
- **Despliegue**: Docker, AWS/GCP (opcional)

## 📦 Instalación y Configuración

### Prerrequisitos
- Node.js (v16 o superior)
- MongoDB (local o Atlas)
- npm o yarn

### Pasos de instalación

1. **Clonar el repositorio**
```bash
git clone https://github.com/digital-zero/surl-collaboration.git
cd surl-collaboration
```

2. **Instalar dependencias**
```bash
# Backend
cd backend
npm install

# Frontend
cd ../frontend
npm install
```

3. **Configurar variables de entorno**
```bash
# Crear archivo .env en backend/
MONGODB_URI=tu_cadena_de_conexion_mongodb
JWT_SECRET=tu_clave_secreta_jwt
PORT=5000
BASE_URL=http://localhost:5000
```

4. **Ejecutar en desarrollo**
```bash
# Backend (terminal 1)
cd backend
npm run dev

# Frontend (terminal 2)
cd frontend
npm start
```

## 🏗️ Estructura del Proyecto

```
surl-collaboration/
├── backend/
│   ├── controllers/
│   ├── models/
│   ├── routes/
│   ├── middleware/
│   └── config/
├── frontend/
│   ├── src/
│   │   ├── components/
│   │   ├── pages/
│   │   ├── hooks/
│   │   └── utils/
│   └── public/
├── docs/
└── scripts/
```

## 🤝 Guía de Contribución

### Flujo de trabajo

1. **Fork** del repositorio
2. Crear una **rama feature** (`git checkout -b feature/AmazingFeature`)
3. **Commit** de cambios (`git commit -m 'Add AmazingFeature'`)
4. **Push** a la rama (`git push origin feature/AmazingFeature`)
5. Abrir un **Pull Request**

### Convenciones de código

- **Commits**: Seguir convención Conventional Commits
- **Código**: Usar ESLint y Prettier configurados
- **Testing**: Escribir tests para nuevas funcionalidades

### Ramas principales

- `main`: Producción (solo merges desde develop)
- `develop`: Desarrollo (integración de features)
- `feature/*`: Nuevas funcionalidades
- `hotfix/*`: Correcciones urgentes

## 📋 Issues y Pull Requests

### Crear un Issue
- Usar plantillas proporcionadas
- Describir claramente el problema o feature
- Incluir pasos para reproducir (si aplica)

### Proceso de PR
1. Revisión de código por al menos 2 maintainers
2. Pasar todos los tests
3. Actualizar documentación si es necesario
4. Aprobación antes del merge

## 🧪 Testing

```bash
# Ejecutar tests backend
cd backend
npm test

# Ejecutar tests frontend
cd frontend
npm test
```

## 📊 Estado del Proyecto

[![Build Status](https://img.shields.io/github/actions/workflow/status/digital-zero/surl-collaboration/ci.yml?branch=main)](https://github.com/digital-zero/surl-collaboration/actions)
[![Coverage](https://img.shields.io/codecov/c/github/digital-zero/surl-collaboration)](https://codecov.io/gh/digital-zero/surl-collaboration)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)

## 📝 Licencia

Este proyecto está bajo la Licencia MIT - ver el archivo [LICENSE](LICENSE) para más detalles.

## 👥 Equipo de Desarrollo

- **Product Owner**: [Nombre]
- **Scrum Master**: [Nombre]
- **Developers**: [Nombres del equipo]

## 📞 Contacto y Soporte

- **Discord**: [Enlace al servidor]
- **Email**: equipo@digitalzero.surl
- **Documentación**: [Wiki del proyecto](https://github.com/digital-zero/surl-collaboration/wiki)

## 🙏 Agradecimientos

Gracias a todos los colaboradores que han ayudado a hacer de Digital Zero SURL una realidad.

---

⭐ ¡Dale una estrella al repositorio si te gusta el proyecto!
