# 🚀 Task Planner - Smart Reminder System

A comprehensive PHP-based task management and reminder system that helps users organize tasks and receive automated email notifications. Built with modern web technologies and best practices.

## 📋 Table of Contents

- [Features](#-features)
- [Architecture](#-architecture)
- [System Diagram](#-system-diagram)
- [Technology Stack](#-technology-stack)
- [Installation](#-installation)
- [Usage](#-usage)
- [API Endpoints](#-api-endpoints)
- [Cron Jobs](#-cron-jobs)
- [Skills Demonstrated](#-skills-demonstrated)
- [Project Structure](#-project-structure)

## ✨ Features

### 🎯 Core Functionality
- **Task Management**: Create, update, delete, and mark tasks as complete
- **Email Subscription System**: Secure email verification with 6-digit codes
- **Automated Reminders**: Scheduled email notifications for pending tasks
- **User Management**: Subscribe/unsubscribe functionality with tracking
- **Real-time Updates**: Dynamic task status updates without page refresh

### 🔐 Security Features
- Email verification system with time-limited codes
- Duplicate task prevention
- Input validation and sanitization
- Secure SMTP email configuration

### 📧 Email System
- PHPMailer integration for reliable email delivery
- HTML email templates
- Unsubscribe management
- YouTube channel promotion integration

## 🏗️ Architecture

The system follows a **MVC-like pattern** with clear separation of concerns:

```
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   Frontend      │    │   Backend       │    │   Data Layer    │
│   (HTML/CSS/JS) │◄──►│   (PHP Logic)   │◄──►│   (Text Files)  │
└─────────────────┘    └─────────────────┘    └─────────────────┘
         │                       │                       │
         ▼                       ▼                       ▼
┌─────────────────┐    ┌─────────────────┐    ┌─────────────────┐
│   User Input    │    │   Business      │    │   File Storage  │
│   & Display     │    │   Logic         │    │   & Management  │
└─────────────────┘    └─────────────────┘    └─────────────────┘
```

## 🔄 System Diagram

```mermaid
graph TD
    A[User] --> B[Web Interface]
    B --> C[Task Management]
    B --> D[Email Subscription]
    
    C --> E[Add Task]
    C --> F[Update Task]
    C --> G[Delete Task]
    C --> H[Mark Complete]
    
    D --> I[Email Verification]
    I --> J[Send Verification Code]
    J --> K[Verify Code]
    K --> L[Add to Subscribers]
    
    M[Cron Job] --> N[Send Reminders]
    N --> O[Get Pending Tasks]
    N --> P[Get Subscribers]
    O --> Q[Generate Email]
    P --> Q
    Q --> R[Send via SMTP]
    
    S[Unsubscribe] --> T[Remove from Subscribers]
    T --> U[Add to Unsubscribed]
    U --> V[Send Resubscribe Reminders]
    
    style A fill:#e1f5fe
    style B fill:#f3e5f5
    style M fill:#fff3e0
    style R fill:#e8f5e8
```

## 🛠️ Technology Stack

### Backend
- **PHP 8.3+** - Core server-side language
- **Composer** - Dependency management
- **PHPMailer 6.10** - Email functionality
- **SMTP** - Email delivery protocol

### Frontend
- **HTML5** - Semantic markup
- **CSS3** - Modern styling with Grid layout
- **JavaScript** - Dynamic interactions
- **Responsive Design** - Mobile-friendly interface

### Infrastructure
- **WAMP64** - Windows Apache MySQL PHP stack
- **File-based Storage** - Simple, efficient data persistence
- **Cron Jobs** - Automated task scheduling

## 🚀 Installation

### Prerequisites
- WAMP64 or similar local server stack
- PHP 8.3 or higher
- Composer installed

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd reminder
   ```

2. **Install dependencies**
   ```bash
   cd src
   composer install
   ```

3. **Configure email settings**
   ```php
   // Edit src/config.php
   define('SMTP_USERNAME', 'your-email@gmail.com');
   define('SMTP_PASSWORD', 'your-app-password');
   ```

4. **Set up cron jobs**
   ```bash
   # Windows (Task Scheduler)
   # Run: src/send_reminders.bat
   
   # Linux/Mac
   # Add to crontab: */30 * * * * php /path/to/src/send_reminders.php
   ```

5. **Access the application**
   ```
   http://localhost/reminder/src/
   ```

## 📱 Usage

### Task Management
1. **Add Task**: Enter task name and click "Add Task"
2. **Complete Task**: Check the checkbox to mark as complete
3. **Delete Task**: Click the delete button to remove tasks

### Email Subscription
1. **Subscribe**: Enter email and click "Subscribe to Reminders"
2. **Verify**: Check inbox for verification email
3. **Receive Reminders**: Get automated notifications for pending tasks

### Unsubscribe
- Click unsubscribe link in any reminder email
- Or use the unsubscribe form directly

## 🔌 API Endpoints

| Method | Endpoint | Description |
|--------|----------|-------------|
| POST | `/` | Add new task |
| POST | `/` | Subscribe email |
| POST | `/` | Update task status |
| POST | `/` | Delete task |
| GET | `/verify.php` | Verify email subscription |
| GET | `/unsubscribe.php` | Unsubscribe from notifications |

## ⏰ Cron Jobs

### Automated Reminders
```bash
# Send task reminders every 30 minutes
*/30 * * * * php /path/to/src/send_reminders.php

# Send resubscribe reminders every hour
0 * * * * php /path/to/src/send_reminders.php
```

### Batch Files (Windows)
- `send_reminders.bat` - Execute reminder script
- `setup_cron.bat` - Configure scheduled tasks

## 💡 Skills Demonstrated

### 🎯 **Backend Development**
- **PHP Programming**: Object-oriented PHP with modern syntax
- **Email Integration**: SMTP configuration and PHPMailer implementation
- **File I/O Operations**: Efficient text file-based data storage
- **Security**: Input validation, sanitization, and verification systems

### 🌐 **Web Development**
- **Full-Stack Development**: Complete web application from database to UI
- **Responsive Design**: Mobile-first, cross-device compatibility
- **User Experience**: Intuitive interface with real-time updates
- **Form Handling**: Secure form processing and validation

### 🔧 **DevOps & Automation**
- **Cron Jobs**: Automated task scheduling and execution
- **Composer**: Dependency management and autoloading
- **Logging**: Comprehensive error logging and debugging
- **Batch Scripts**: Windows automation scripts

### 📊 **Data Management**
- **Data Persistence**: File-based storage system
- **CRUD Operations**: Create, Read, Update, Delete functionality
- **Data Validation**: Input sanitization and duplicate prevention
- **State Management**: Task status tracking and updates

### 🚀 **Advanced Features**
- **Email Verification**: Secure subscription system with time-limited codes
- **Automated Reminders**: Scheduled email notifications
- **User Management**: Subscription lifecycle management
- **Integration**: YouTube channel promotion system

## 📁 Project Structure

```
reminder/
├── README.md                 # Project documentation
├── src/                     # Source code directory
│   ├── index.php           # Main application entry point
│   ├── functions.php       # Core business logic
│   ├── config.php          # Configuration settings
│   ├── send_reminders.php  # Automated reminder system
│   ├── verify.php          # Email verification handler
│   ├── unsubscribe.php     # Unsubscribe functionality
│   ├── cron.php            # Cron job execution
│   ├── composer.json       # PHP dependencies
│   ├── composer.lock       # Locked dependency versions
│   ├── vendor/             # Composer packages
│   ├── tasks.txt           # Task data storage
│   ├── subscribers.txt     # Email subscriber list
│   ├── pending_subscription.txt  # Pending verifications
│   ├── unsubscribed_users.txt    # Unsubscribed tracking
│   ├── send_reminders.bat  # Windows batch script
│   └── setup_cron.bat      # Cron setup script
```

## 🔮 Future Enhancements

- [ ] Database integration (MySQL/PostgreSQL)
- [ ] User authentication system
- [ ] RESTful API endpoints
- [ ] Mobile app development
- [ ] Advanced task categories and priorities
- [ ] Team collaboration features
- [ ] Analytics and reporting dashboard

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

This project is open source and available under the [MIT License](LICENSE).

## 👨‍💻 Author

**Pranav Malwatkar** - Full-Stack Developer
- YouTube: [SkillUpWithPranav](https://www.youtube.com/@SkillUpWithPranav)
- Email: pranavmalwatkar142@gmail.com

---

⭐ **Star this repository if you find it helpful!**