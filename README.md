# API para servicios ADN
Este proyecto es una API que expone servicios para la detección
de mutantes en ADN, consulta del listado de las últimas peticiones realizadas y
consulta de las estadísticas generales sobre los ADN's analizados
## 🚀 Tabla de Contenidos
- [Tecnologías Utilizadas](#tecnologías-utilizadas)
- [Decisiones de Arquitectura](#decisiones-de-arquitectura)
- [Instalación y Configuración](#instalación-y-configuración)
- [Uso de la API](#uso-de-la-api)

---

## 🛠 Tecnologías Utilizadas

### Backend
- **Laravel**: Framework PHP para la API.
- **PostgreSQL**: Base de datos para el almacenamiento de registros y estadísticas.
- **SUPABASE**: Servicio en la nube donde estará hosteada la base de datos de PostgreSQL

## 🏛 Decisiones de Arquitectura

Para este proyecto se optó por una **Arquitectura de Capas**:

1.  **Capa de Controladores (AdnController):** Punto de acceso a la API para consumir los servicios expuestos.
2.  **Capa de Negocios:** Clases encargadas de manejar la lógica de las decisiones de negocio que requiera el sistema.
3.  **Capa de Persistencia:** Encargada de ser el intermediario entre el sistema y el acceso a la base de datos.
4.  **Capa de Modelos:** Se utiliza para tener una representación orientada a objetos que permita manejar la información del sistema de una manera más sencilla y flexible.
- La justificación de esta decisión arquitectónica es la siguiente:
    - Separación clara de responsabilidades, cada capa se encarga de una sola tarea u objetivo.
    - Facilita el mantenimiento del código, ya que si necesitas modificar o verificar algo sabes en qué capa encontrar la funcionalidad o servicio que necesitas. 
    - Permite escalar el sistema más fácilmente, puesto que al saber que capa hace que cosa, simplemente es cuestión de separar por Modelo (ejemplo: ADN, AdnEndpoints, AdnNegocio, AdnPersistencia).

- **Flujo:** Controlador ---> Negocio ---> Persistencia---->Base de Datos
---

## 💻 Instalación y Configuración

### Requisitos Previos
- PHP
- Composer
- Servidor PostgreSQL

### Configuración del Backend
1. Clonar el repositorio. 
2. Entrar a la carpeta del servidor: cd backend-api. 
3. Instalar dependencias: composer install. 
4. Configurar tus credenciales de base de datos en el .env. 
5. Generar la clave de aplicación: php artisan key:generate. 
6. Crear una base de datos en tu servidor PostgresSql 
7. Ejecutar migraciones: php artisan migrate. 
8. Iniciar servidor: php artisan serve

## 📑 Uso de la API

### 1. Verificar Mutación
**POST** `/api/mutant`
- **Cuerpo (JSON):** `{ "adnSecuencia": ["ATGCGA","CAGTGC","TTATGT","AGAAGG","CCCCTA","TCACTG"] }`
- **Respuesta:**
    - `200 OK` si es mutante.
    - `403 Forbidden` si no es mutante.

### 2. Estadísticas
**GET** `/api/stats`
- **Respuesta:**
  ```json
  {
    "count_mutations": 40,
    "count_no_mutation": 100,
    "ratio": 0.4
  }

### 3. Listados de peticiones
**GET** `/api/list`
- **Respuesta:**
  ```json
  {
    [
    {
        "sequence": [
            "TA",
            "CG"
        ],
        "has_mutation": false,
        "created_at": "2026-02-01T07:41:00.000000Z"
    },
    {
        "sequence": [
            "ATGCGA",
            "ACAGTG",
            "ATTATG",
            "AGAAGG",
            "GCCTTA",
            "TCACTG"
        ],
        "has_mutation": false,
        "created_at": "2026-02-01T07:05:41.000000Z"
    },
    {
        "sequence": [
            "ATGCGA",
            "CAGTGC",
            "TTATGT",
            "AGAAGG",
            "CCCCTA",
            "TCACTG"
        ],
        "has_mutation": true,
        "created_at": "2026-01-31T21:45:54.000000Z"
    },
    {
        "sequence": [
            "ATGCGTTCGA"
        ],
        "has_mutation": true,
        "created_at": "2026-01-31T06:57:27.000000Z"
    }
    ]
  }

## Observaciones
La api no estará hosteada en ningún servicio de nube, debido a problemas de temas de billing con la tarjeta de mi banco,
por ende esto lo sustituiré utilizando una base de datos en la nube utilizando **supabase.**
- el errror que tenía era el siguiente:  
  Please enter your numeric choice:  17

'ERROR: (gcloud.app.create) INVALID_ARGUMENT: The project must have a billing account attached.'

- Las credenciales las mantendré de uso personal de supabase por seguridad, pero se puede crear una base de datos local en postgreSQL
