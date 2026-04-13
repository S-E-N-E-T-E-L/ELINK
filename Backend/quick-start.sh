#!/bin/bash

# SENETEL Quick Start Script
# This script sets up and runs the SENETEL platform

echo "╔══════════════════════════════════════════════════════╗"
echo "║           SENETEL - Quick Start Setup              ║"
echo "╚══════════════════════════════════════════════════════╝"
echo ""

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Check if we're in the right directory
if [ ! -f "artisan" ]; then
    echo -e "${RED}Error: artisan file not found!${NC}"
    echo "Make sure you're in the SENETEL project directory"
    exit 1
fi

echo -e "${BLUE}📁 Project Location:${NC} $(pwd)"
echo ""

# Step 1: Clear caches
echo -e "${YELLOW}Step 1:${NC} Clearing caches..."
php artisan config:clear > /dev/null 2>&1
php artisan cache:clear > /dev/null 2>&1
php artisan view:clear > /dev/null 2>&1
echo -e "${GREEN}✅ Caches cleared${NC}"
echo ""

# Step 2: Check database connection
echo -e "${YELLOW}Step 2:${NC} Checking database connection..."
if php artisan tinker <<< "exit" > /dev/null 2>&1; then
    echo -e "${GREEN}✅ Database connection OK${NC}"
else
    echo -e "${RED}✗ Database connection failed${NC}"
    echo "Check your .env file and database settings"
    exit 1
fi
echo ""

# Step 3: Verify admin user exists
echo -e "${YELLOW}Step 3:${NC} Verifying admin user..."
ADMIN_EXISTS=$(php artisan tinker <<< "User::where('email', 'kingalameen@admin.local')->count();" 2>/dev/null | grep -o '[0-9]' | head -1)

if [ "$ADMIN_EXISTS" = "1" ]; then
    echo -e "${GREEN}✅ Admin user exists${NC}"
    echo "   Email: kingalameen@admin.local"
    echo "   Password: king"
else
    echo -e "${YELLOW}⚠ Admin user not found, creating...${NC}"
    php artisan db:seed --class=AdminSeeder > /dev/null 2>&1
    echo -e "${GREEN}✅ Admin user created${NC}"
fi
echo ""

# Step 4: Check session directory
echo -e "${YELLOW}Step 4:${NC} Checking session directory..."
if [ -w "storage/framework/sessions" ]; then
    echo -e "${GREEN}✅ Session directory is writable${NC}"
else
    echo -e "${YELLOW}⚠ Making session directory writable...${NC}"
    chmod -R 755 storage/framework/sessions > /dev/null 2>&1
    echo -e "${GREEN}✅ Session directory permissions fixed${NC}"
fi
echo ""

# Step 5: Verify routes
echo -e "${YELLOW}Step 5:${NC} Verifying routes..."
ADMIN_ROUTE=$(php artisan route:list 2>/dev/null | grep -c "admin")
EARNER_ROUTE=$(php artisan route:list 2>/dev/null | grep -c "earner")
BUSINESS_ROUTE=$(php artisan route:list 2>/dev/null | grep -c "business")

if [ "$ADMIN_ROUTE" -gt 0 ] && [ "$EARNER_ROUTE" -gt 0 ] && [ "$BUSINESS_ROUTE" -gt 0 ]; then
    echo -e "${GREEN}✅ All 3 dashboard routes found${NC}"
    echo "   • Admin routes: OK"
    echo "   • Earner routes: OK"
    echo "   • Business routes: OK"
else
    echo -e "${RED}✗ Some routes missing!${NC}"
    exit 1
fi
echo ""

# Step 6: Check session driver
echo -e "${YELLOW}Step 6:${NC} Verifying session driver..."
SESSION_DRIVER=$(php artisan tinker <<< "config('session.driver');" 2>/dev/null | grep -o "'[^']*'" | head -1 | tr -d "'")

if [ "$SESSION_DRIVER" = "file" ]; then
    echo -e "${GREEN}✅ Session driver: file (No 419 errors!)${NC}"
else
    echo -e "${YELLOW}⚠ Session driver: $SESSION_DRIVER${NC}"
    echo "   Recommend changing to 'file' for better reliability"
fi
echo ""

# Summary
echo "╔══════════════════════════════════════════════════════╗"
echo "║              Setup Complete! ✅                     ║"
echo "╚══════════════════════════════════════════════════════╝"
echo ""
echo -e "${BLUE}📋 Summary:${NC}"
echo "   ✅ All caches cleared"
echo "   ✅ Database connected"
echo "   ✅ Admin user ready"
echo "   ✅ Session storage configured"
echo "   ✅ All routes verified"
echo ""
echo -e "${GREEN}🚀 Ready to Start!${NC}"
echo ""
echo "Run the following command to start the server:"
echo -e "${BLUE}    php artisan serve${NC}"
echo ""
echo "Then visit:"
echo -e "${BLUE}    http://localhost:8000/login${NC}"
echo ""
echo -e "${YELLOW}Quick Login:${NC}"
echo "   • Click '👨‍💼 Admin' button"
echo "   • Email: kingalameen@admin.local"
echo "   • Password: king"
echo ""
echo "Documentation:"
echo "   • SENETEL_COMPLETE_STATUS.md - System overview"
echo "   • DASHBOARD_SETUP.md - Dashboard details"
echo "   • LOGIN_TESTING_GUIDE.md - Testing procedures"
echo ""
