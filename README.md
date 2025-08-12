# Bumpa Application

Full-stack application with React frontend and backend API, containerized with Docker.

## Quick Start

### Prerequisites
- Docker
- Docker Compose

### Running the Application

1. **Clone the repository and navigate to the project root**
   ```bash
   git clone https://github.com/doobie-droid/bumpa-fullstack-assessment-test
   cd bumpa-fullstack-assessment-test
   ```

2. **Start all services**
   ```bash
   docker-compose up --build
   ```

3. **Access the application**
   - **Frontend (React)**: [http://localhost:5173](http://localhost:5173)
   - **Backend API Documentation**: [http://localhost:8000/documentation](http://localhost:8000/documentation)

### Individual Services

**Start specific services:**
```bash
# Backend + Database only
docker-compose up --build app mysql

# Frontend only
docker-compose up --build frontend

# Stop all services
docker-compose down
```

**View logs:**
```bash
docker-compose logs app      # Backend logs
docker-compose logs frontend # Frontend logs
docker-compose logs mysql    # Database logs
```

## Project Structure

```
├── docker-compose.yml     # Docker orchestration
├── frontend/             # React application
│   ├── Dockerfile
│   └── package.json
└── backend/              # Backend API
    ├── Dockerfile
    └── nginx/           # Nginx configuration
```

## Environment

- **Node.js**: 20
- **Database**: MySQL
- **Web Server**: Nginx
- **Container Runtime**: Docker