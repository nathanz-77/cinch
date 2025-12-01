------------------------------------------------------------------------

## 🏗 Architecture Overview

### Backend (AWS EC2 + Docker)

  Service            Description                          Port
  ------------------ ------------------------------------ --------
  Catalog Service    Handles products & catalog data      `8001`
  Checkout Service   Handles orders, checkout, payments   `8002`
  Email Service      Handles email notifications          `8003`
  MySQL              Central database                     `3306`

------------------------------------------------------------------------

### Frontend (Vue + TypeScript on AWS S3)

The frontend is: - Built using **Vue 3 + TypeScript** - Compiled using
`npm run build` - Deployed as a **static website to AWS S3** - Accessed
via the **S3 Website URL**

Example:

    http://cinch-vue-fe.s3-website-ap-southeast-2.amazonaws.com

------------------------------------------------------------------------

## 🚀 Tech Stack

### Backend

-   Laravel 10+
-   PHP 8.2
-   MySQL 8
-   Docker & Docker Compose
-   AWS EC2 (Amazon Linux 2023)

### Frontend

-   Vue 3
-   TypeScript
-   Vite
-   AWS S3 Static Website Hosting

------------------------------------------------------------------------

## 📦 Repository Structure

    /
    ├── catalog-service/        # Laravel Catalog Microservice
    ├── checkout-service/       # Laravel Checkout Microservice
    ├── email-service/          # Laravel Email Microservice
    ├── docker-compose.yml
    └── README.md

------------------------------------------------------------------------

## ⚙️ Backend Setup (EC2)

### 1. SSH Into EC2

``` bash
ssh -i cinch.pem ec2-user@YOUR_EC2_PUBLIC_IP
```

------------------------------------------------------------------------

### 2. Install Docker & Docker Compose

``` bash
sudo dnf update -y
sudo dnf install docker -y
sudo systemctl start docker
sudo systemctl enable docker
sudo usermod -aG docker ec2-user
newgrp docker
```

Install Docker Compose:

``` bash
sudo curl -L "https://github.com/docker/compose/releases/download/v2.27.0/docker-compose-linux-x86_64" -o /usr/local/bin/docker-compose
sudo chmod +x /usr/local/bin/docker-compose
docker-compose --version
```

------------------------------------------------------------------------

### 3. Clone the Repository

``` bash
git clone https://github.com/nathanz-77/cinch.git app
cd app
```

------------------------------------------------------------------------

### 4. Environment Setup

Each service uses its own `.env.docker` file:

    catalog-service/.env.docker
    checkout-service/.env.docker
    email-service/.env.docker

After updating any `.env.docker` file:

``` bash
docker-compose down
docker-compose up -d --build
```

------------------------------------------------------------------------

### 5. Start All Backend Services

``` bash
docker-compose up -d --build
```

Verify:

``` bash
docker ps
```

Expected services: - `app-catalog-1` - `app-checkout-1` -
`app-email-1` - `app-mysql-1`

------------------------------------------------------------------------

## 🗄 Database Access

Login to MySQL:

``` bash
docker exec -it app-mysql-1 mysql -u root -p
```

Run migrations:

``` bash
docker exec -it app-catalog-1 php artisan migrate
docker exec -it app-checkout-1 php artisan migrate
docker exec -it app-email-1 php artisan migrate
```

------------------------------------------------------------------------

## 📤 Adding Test Products

Example SQL:

``` sql
INSERT INTO products (name, description, price, stock, created_at, updated_at)
VALUES (
  'Cinch Test Product',
  'This is a test product added manually',
  1499.99,
  10,
  NOW(),
  NOW()
);
```

------------------------------------------------------------------------

## 🌐 Frontend Deployment (AWS S3)

### 1. Build Frontend Locally

``` bash
npm install
npm run build
```

This generates:

    dist/

------------------------------------------------------------------------

### 2. Upload to S3 Bucket

Upload contents of `dist/`: - `index.html` - `assets/` - `favicon.ico`

------------------------------------------------------------------------

### 3. Enable Static Hosting on S3

Set: - Index document: `index.html` - Error document: `index.html`

------------------------------------------------------------------------

### 4. Permissions (Public Access)

Bucket Policy Example:

``` json
{
  "Version": "2012-10-17",
  "Statement": [
    {
      "Effect": "Allow",
      "Principal": "*",
      "Action": "s3:GetObject",
      "Resource": "arn:aws:s3:::cinch-vue-fe/*"
    }
  ]
}
```

------------------------------------------------------------------------

## 🔄 Updating the Frontend

Every time you update Vue:

``` bash
npm run build
```

Then re-upload **only the `dist/` contents** to S3.

------------------------------------------------------------------------

## ✅ Current Deployment Status

  Component              Status
  ---------------------- ------------
  EC2 Instance           ✅ Running
  Docker Microservices   ✅ Running
  MySQL                  ✅ Running
  Vue Frontend on S3     ✅ Live
