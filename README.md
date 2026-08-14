# E-commerce Web Application

> An e-commerce web application deployed with LEMP stack

## Overview
This project applies LEMP stack (Linux, Nginx, MySQL, PHP) to power a web application. 

## Project structure
```text
├── admin/              # Admin panel and management functions
├── database/           # Database connection and some SQL scripts
├── images/             # Images resource
├── style/              # CSS 
├── uploads/            # Users' uploaded file
│
├── *.php               # Main application files
│
├── README.md
└── .gitignore
```
## Features

### Visitor
- View products
- Manage cart
- Place order
- Manage personal profile
### Admin
- CRUD on Products, Users
- Manage orders
### Other features
- SQL injection prevention with MySQL's prepared statement
- XSS prevention with `htmlspecialchars()` function
- Passwords are hashed with `bcrypt` algorithm
- Concurrency handling with Nginx
## Technologies
- PHP: Backend application logic and server-side processing
- MySQL: Database management
- Nginx: Web server used to serve and deploy the application
- Linux (Ubuntu): Development and deployment environment
- HTML: Structure of webpage
- Bootstrap, CSS: Front-end styling

## Architecture
```text
                         HTTP Requests
                               │
                               ▼
                    ┌────────────────────┐
                    │       Nginx        │
                    │                    │
                    │ Event-driven       │
                    │ Connection handler │
                    └─────────┬──────────┘
                              │
                    Static    │    Dynamic
                    Files     │    Requests
                       │      │
                       ▼      ▼
                    HTML/CSS  PHP-FPM
                              │
                              ▼
                         PHP Application
                              │
                              ▼
                           MySQL
```
### Request Flow

1. The client sends an HTTP request to Nginx.
2. Nginx handles the incoming connection using its event-driven architecture.
3. Static resources such as HTML, CSS, images, and JavaScript can be served directly by Nginx.
4. Dynamic PHP requests are forwarded to PHP-FPM through FastCGI.
5. PHP executes the application logic and communicates with MySQL when database access is required.
6. The generated response is returned to the client through Nginx.

## Limitations
The current implementation still lacks some advanced security mechanisms and needed to be further developed

## License
This project is licensed under the MIT License.  