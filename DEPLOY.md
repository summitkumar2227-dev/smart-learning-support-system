# 🚀 Deploying the Smart Learning Support System

The **Smart Learning Support System** is fully optimized, containerized, and ready for deployment. It uses a high-performance, lightweight Docker configuration with **PHP 8.3 CLI (Alpine)** and **SQLite**. 

Because this is a fully dynamic application with database-driven states, you can deploy it to any cloud host that accepts a `Dockerfile`.

Below are the step-by-step instructions for the two best **free** hosting solutions:
*   **Option A: Render** (100% Free, **No credit card required**, 15-minute idle spin-down)
*   **Option B: Koyeb** (100% Free, **No idle spin-down/cold-starts**, requires credit card for verification only)

---

## 🛠️ Step 1: Push Your Code to GitHub

Both Render and Koyeb deploy automatically by connecting to your GitHub repository. The local Git repository has already been initialized and committed for you. Follow these steps to push it to your account:

1. **Go to GitHub**: Open [github.com](https://github.com/) and log in.
2. **Create a New Repository**:
   * Click **New** (or the `+` icon in the top-right corner).
   * Name your repository (e.g., `smart-learning-support-system`).
   * Set it to **Private** or **Public** (either is fine).
   * **Do not** initialize it with a README, `.gitignore`, or license (the local project already has them).
   * Click **Create repository**.
3. **Link and Push**:
   Open your terminal/PowerShell in this directory (`c:\Users\Ashish\Downloads\simplelearn`) and run:
   ```powershell
   # 1. Add your new GitHub repository as the remote destination
   git remote add origin https://github.com/YOUR_GITHUB_USERNAME/smart-learning-support-system.git

   # 2. Push your main branch to GitHub
   git push -u origin main
   ```
   *(Replace `YOUR_GITHUB_USERNAME` with your actual GitHub username).*

---

## ☁️ Option A: Deploy to Render (No Credit Card Required)

Render is the simplest cloud hosting platform. It is completely free and does not require any credit card information.

### 📋 Deploy Steps:
1. **Sign Up/Log In**: Go to the [Render Dashboard](https://dashboard.render.com/) and log in (signing up with GitHub is easiest).
2. **Create a New Web Service**:
   * Click the **New +** button in the top right.
   * Select **Web Service**.
3. **Connect GitHub**:
   * Search for your repository `smart-learning-support-system` under "Connect a repository".
   * Click **Connect**.
4. **Configure the Service**:
   * **Name**: `smart-learning-support-system`
   * **Region**: Choose the closest one to you (e.g., *Singapore* or *Oregon*).
   * **Branch**: `main`
   * **Root Directory**: Leave blank (root).
   * **Runtime**: Select **Docker** (Render will automatically detect your `Dockerfile`).
   * **Instance Type**: Select **Hobby (Free)**.
5. **Set Environment Variables**:
   Scroll down and click **Advanced** -> **Add Environment Variable**. Add the following:

   | Key | Value | Description |
   | :--- | :--- | :--- |
   | `APP_KEY` | `base64:OYV4WqocihgEcArr+ly8xR4LjI+lEbVM0WMRDwL8ljw=` | Your secure app encryption key |
   | `APP_ENV` | `production` | Production environment state |
   | `APP_DEBUG` | `false` | Disable debug logs to users |
   | `APP_URL` | `https://your-app-name.onrender.com` | Change this to your Render service URL once generated |
   | `DB_CONNECTION` | `sqlite` | Use SQLite database |
   | `DB_DATABASE` | `/app/database/database.sqlite` | Absolute path inside the container |
   | `SESSION_DRIVER` | `database` | Stores user sessions in SQLite |
   | `CACHE_STORE` | `database` | Stores system cache in SQLite |
   | `QUEUE_CONNECTION` | `database` | Runs background jobs in SQLite |

6. **Deploy**:
   * Click **Create Web Service** at the bottom of the page.
   * Render will build the Docker container, run migrations, seed the database with demo accounts, and bring the application live in about 2–3 minutes!

> [!NOTE]
> **Free Tier Idle Spin-down**: Render's free tier services spin down after 15 minutes of inactivity. When you visit the site after a period of inactivity, the page may take 30–50 seconds to load for the first time while the container wakes up. Subsequent loads will be instant.

---

## ⚡ Option B: Deploy to Koyeb (No Cold Starts / Idle Sleeps)

Koyeb is a modern container platform that offers a free web service. Unlike Render, **Koyeb does not spin down your application when idle**, meaning it loads instant every single time. It requires a credit card for fraud verification during signup, but the free tier is 100% free.

### 📋 Deploy Steps:
1. **Sign Up/Log In**: Go to the [Koyeb Dashboard](https://app.koyeb.com/) and sign up.
2. **Create an App**:
   * Click **Create App**.
   * Choose **GitHub** as the deployment method.
3. **Select Repository**:
   * Choose your repository `smart-learning-support-system`.
   * Set the branch to `main`.
4. **Configure Service**:
   * **Service Type**: Web Service
   * **Builder**: Select **Dockerfile** (this is critical so it uses the pre-configured optimized environment).
   * **Instance Size**: Select **Eco / Nano** (Free Tier - 512MB RAM, 0.1 vCPU).
   * **Region**: Choose Frankfurt or Washington, D.C.
5. **Set Environment Variables**:
   Click **Add Environment Variable** and enter:

   | Key | Value |
   | :--- | :--- |
   | `APP_KEY` | `base64:OYV4WqocihgEcArr+ly8xR4LjI+lEbVM0WMRDwL8ljw=` |
   | `APP_ENV` | `production` |
   | `APP_DEBUG` | `false` |
   | `DB_CONNECTION` | `sqlite` |
   | `DB_DATABASE` | `/app/database/database.sqlite` |
   | `SESSION_DRIVER` | `database` |
   | `CACHE_STORE` | `database` |
   | `QUEUE_CONNECTION` | `database` |

6. **Deploy**:
   * Click **Deploy**.
   * Koyeb will pull your code, build the Docker image, run migrations/seeders, and deploy the system immediately!

---

## 🔑 Post-Deployment Demo Credentials

Once the deployment completes and your app is online, the database will have been automatically seeded. You can log in using these preset credentials:

| Role | Username / ID | Password |
| :--- | :--- | :--- |
| 🛡️ **Administrator** | `admin` | `password` |
| 🏫 **Teacher** | `teacher` | `password` |
| 🎓 **Student** | `stu1001` | `password` |

---
*Created with 💙 by Antigravity.*
