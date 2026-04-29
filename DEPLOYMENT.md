# 🚀 Laravel CRUD - Vercel Deployment Guide

## 📋 Prerequisites
- Vercel Account (free)
- GitHub/GitLab/Bitbucket Account
- Laravel Project Ready

## 🛠️ Step-by-Step Deployment

### Step 1: Prepare Your Project
1. **Create GitHub Repository**
   ```bash
   git init
   git add .
   git commit -m "Initial commit"
   git remote add origin https://github.com/yourusername/laravel-crud.git
   git push -u origin main
   ```

### Step 2: Set Up Vercel
1. **Install Vercel CLI** (optional)
   ```bash
   npm i -g vercel
   ```

2. **Login to Vercel**
   ```bash
   vercel login
   ```

### Step 3: Deploy to Vercel
#### Method 1: Using Vercel Dashboard
1. Go to [vercel.com](https://vercel.com)
2. Click "New Project"
3. Import your GitHub repository
4. Vercel will auto-detect Laravel
5. Configure environment variables:
   - `APP_ENV`: `production`
   - `APP_DEBUG`: `false`
   - `APP_KEY`: Generate with `php artisan key:generate --show`
   - `DB_CONNECTION`: `sqlite`
   - `DB_DATABASE`: `/tmp/database.sqlite`

#### Method 2: Using CLI
```bash
vercel --prod
```

### Step 4: Environment Variables Setup
In Vercel Dashboard → Settings → Environment Variables:
```
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:YOUR_GENERATED_KEY_HERE
DB_CONNECTION=sqlite
DB_DATABASE=/tmp/database.sqlite
```

### Step 5: Database Setup
Since we're using SQLite for simplicity:
1. The database file is automatically created
2. Run migrations on first deployment
3. No external database needed

## 🔧 Configuration Files Created
- `vercel.json` - Vercel configuration
- `api/index.php` - API entry point
- `database/database.sqlite` - SQLite database
- Updated `package.json` with build scripts

## 🌐 Access Your App
After deployment:
- **Web App**: `https://your-app-name.vercel.app`
- **API Documentation**: `https://your-app-name.vercel.app/api/documentation`
- **API Endpoints**: `https://your-app-name.vercel.app/api/posts`

## 🧪 Testing Your Deployment
1. Visit your Vercel URL
2. Test CRUD operations
3. Check API endpoints
4. Verify Swagger documentation

## 🔄 Continuous Deployment
- Push to main branch → Auto-deploy
- Pull requests → Preview deployments
- Environment-specific deployments

## 🚨 Troubleshooting
- **500 Error**: Check environment variables
- **Database Error**: Verify SQLite setup
- **Route Issues**: Clear cache with `php artisan cache:clear`

## 📞 Support
- Vercel Docs: [vercel.com/docs](https://vercel.com/docs)
- Laravel Docs: [laravel.com/docs](https://laravel.com/docs)
