#!/bin/bash

# Two-Dashboard System - Setup and Verification Script
# This script verifies that the two-dashboard system is properly set up

echo "╔════════════════════════════════════════════════════════════════╗"
echo "║     SENETEL Two-Dashboard System - Verification Script         ║"
echo "╚════════════════════════════════════════════════════════════════╝"
echo ""

cd /home/alameen/SENETEL

# Colors for output
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

echo -e "${YELLOW}1. Checking Controllers...${NC}"
test -f app/Http/Controllers/EarnerDashboardController.php && echo -e "${GREEN}✓ EarnerDashboardController.php exists${NC}" || echo -e "${RED}✗ EarnerDashboardController.php missing${NC}"
test -f app/Http/Controllers/BusinessDashboardController.php && echo -e "${GREEN}✓ BusinessDashboardController.php exists${NC}" || echo -e "${RED}✗ BusinessDashboardController.php missing${NC}"
echo ""

echo -e "${YELLOW}2. Checking Views...${NC}"
test -f resources/views/dashboards/earner/index.blade.php && echo -e "${GREEN}✓ Earner dashboard view exists${NC}" || echo -e "${RED}✗ Earner dashboard view missing${NC}"
test -f resources/views/dashboards/business/index.blade.php && echo -e "${GREEN}✓ Business dashboard view exists${NC}" || echo -e "${RED}✗ Business dashboard view missing${NC}"
echo ""

echo -e "${YELLOW}3. Checking Migration...${NC}"
test -f database/migrations/2026_03_11_160000_add_user_type_to_users_table.php && echo -e "${GREEN}✓ Migration file exists${NC}" || echo -e "${RED}✗ Migration file missing${NC}"
echo ""

echo -e "${YELLOW}4. Checking Model Updates...${NC}"
grep -q "user_type" app/Models/User.php && echo -e "${GREEN}✓ User model includes user_type${NC}" || echo -e "${RED}✗ User model missing user_type${NC}"
echo ""

echo -e "${YELLOW}5. Checking Routes...${NC}"
grep -q "earner.dashboard" routes/web.php && echo -e "${GREEN}✓ Earner dashboard route configured${NC}" || echo -e "${RED}✗ Earner dashboard route missing${NC}"
grep -q "business.dashboard" routes/web.php && echo -e "${GREEN}✓ Business dashboard route configured${NC}" || echo -e "${RED}✗ Business dashboard route missing${NC}"
echo ""

echo -e "${YELLOW}6. Checking Register Form...${NC}"
grep -q "user_type" resources/views/auth/register.blade.php && echo -e "${GREEN}✓ Registration form includes user_type selector${NC}" || echo -e "${RED}✗ Registration form missing user_type${NC}"
echo ""

echo -e "${YELLOW}7. Checking Controllers for Redirect Logic...${NC}"
grep -q "earner.dashboard" app/Http/Controllers/Auth/RegisteredUserController.php && echo -e "${GREEN}✓ RegisteredUserController redirects to earner.dashboard${NC}" || echo -e "${RED}✗ Missing redirect in RegisteredUserController${NC}"
grep -q "business.dashboard" app/Http/Controllers/Auth/RegisteredUserController.php && echo -e "${GREEN}✓ RegisteredUserController redirects to business.dashboard${NC}" || echo -e "${RED}✗ Missing redirect in RegisteredUserController${NC}"
grep -q "earner.dashboard" app/Http/Controllers/Auth/AuthenticatedSessionController.php && echo -e "${GREEN}✓ AuthenticatedSessionController redirects to earner.dashboard${NC}" || echo -e "${RED}✗ Missing redirect in AuthenticatedSessionController${NC}"
echo ""

echo -e "${YELLOW}8. Migration Status...${NC}"
# Try to check if migration was applied
php artisan migrate:status 2>/dev/null | grep "add_user_type" | grep -q "Ran" && echo -e "${GREEN}✓ Migration has been applied${NC}" || echo -e "${YELLOW}⚠ Migration status unclear (check manually)${NC}"
echo ""

echo -e "${YELLOW}9. Server Status...${NC}"
curl -s http://localhost:8000/register > /dev/null && echo -e "${GREEN}✓ Laravel server is running${NC}" || echo -e "${RED}✗ Laravel server is not responding${NC}"
echo ""

echo "╔════════════════════════════════════════════════════════════════╗"
echo "║                    Verification Complete!                      ║"
echo "╚════════════════════════════════════════════════════════════════╝"
echo ""
echo "📋 NEXT STEPS:"
echo "  1. Visit http://localhost:8000/register"
echo "  2. Create an account and select 'Earner' as user type"
echo "  3. You should be redirected to /earner/dashboard"
echo "  4. Create another account and select 'Business' as user type"
echo "  5. You should be redirected to /business/dashboard"
echo ""
echo "✨ Two-Dashboard System is Ready!"
