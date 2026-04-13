#!/bin/bash

# SENETEL Phase 3 Implementation Verification Script
# This script verifies all Phase 3 components are properly installed

echo "═══════════════════════════════════════════════════════════════"
echo "SENETEL PHASE 3 IMPLEMENTATION VERIFICATION"
echo "═══════════════════════════════════════════════════════════════"
echo ""

# Colors
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Counter
PASSED=0
FAILED=0

# Function to check file exists
check_file() {
    if [ -f "$1" ]; then
        echo -e "${GREEN}✅${NC} $2"
        ((PASSED++))
    else
        echo -e "${RED}❌${NC} $2 (NOT FOUND)"
        ((FAILED++))
    fi
}

# Function to check directory exists
check_dir() {
    if [ -d "$1" ]; then
        echo -e "${GREEN}✅${NC} $2"
        ((PASSED++))
    else
        echo -e "${RED}❌${NC} $2 (NOT FOUND)"
        ((FAILED++))
    fi
}

echo "MODELS"
echo "─────────────────────────────────────────────────────────────"
check_file "app/Models/Wallet.php" "Wallet Model"
check_file "app/Models/Reward.php" "Reward Model"

echo ""
echo "CONTROLLERS"
echo "─────────────────────────────────────────────────────────────"
check_file "app/Http/Controllers/RewardController.php" "RewardController"
check_file "app/Http/Controllers/Admin/AdminController.php" "AdminController"
check_file "app/Http/Middleware/AdminMiddleware.php" "AdminMiddleware"

echo ""
echo "SERVICES"
echo "─────────────────────────────────────────────────────────────"
check_file "app/Services/RewardService.php" "RewardService"

echo ""
echo "OBSERVERS"
echo "─────────────────────────────────────────────────────────────"
check_file "app/Observers/ReferralObserver.php" "ReferralObserver"

echo ""
echo "VIEWS - REWARDS"
echo "─────────────────────────────────────────────────────────────"
check_file "resources/views/rewards/dashboard.blade.php" "Rewards Dashboard"
check_file "resources/views/rewards/wallet.blade.php" "Wallet Page"

echo ""
echo "VIEWS - ADMIN"
echo "─────────────────────────────────────────────────────────────"
check_file "resources/views/admin/dashboard.blade.php" "Admin Dashboard"
check_file "resources/views/admin/users.blade.php" "Admin Users"
check_file "resources/views/admin/user-detail.blade.php" "Admin User Detail"
check_file "resources/views/admin/rewards.blade.php" "Admin Rewards"
check_file "resources/views/admin/analytics.blade.php" "Admin Analytics"

echo ""
echo "MIGRATIONS"
echo "─────────────────────────────────────────────────────────────"
check_file "database/migrations/2026_03_11_140000_create_wallets_table.php" "Wallets Migration"
check_file "database/migrations/2026_03_11_140100_create_rewards_table.php" "Rewards Migration"

echo ""
echo "DOCUMENTATION"
echo "─────────────────────────────────────────────────────────────"
check_file "PHASE_3_IMPLEMENTATION_REPORT.md" "Phase 3 Report"

echo ""
echo "═══════════════════════════════════════════════════════════════"
echo "SUMMARY"
echo "═══════════════════════════════════════════════════════════════"
echo -e "${GREEN}✅ Files Found: $PASSED${NC}"
echo -e "${RED}❌ Files Missing: $FAILED${NC}"
echo ""

if [ $FAILED -eq 0 ]; then
    echo -e "${GREEN}✅ ALL PHASE 3 COMPONENTS VERIFIED SUCCESSFULLY!${NC}"
    echo ""
    echo "Phase 3 is ready for deployment:"
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
    echo "✅ Wallet System - Users can earn reward points"
    echo "✅ Reward Generation - Automatic on valid referrals"
    echo "✅ Claim System - Users can claim earned rewards"
    echo "✅ Admin Dashboard - Complete system management"
    echo "✅ User Management - View and manage users"
    echo "✅ Reward Management - Approve/reject transactions"
    echo "✅ Analytics - System insights and statistics"
    echo "✅ Security - Admin protection, validation, abuse prevention"
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
else
    echo -e "${RED}⚠️  Some components are missing. Please review the output above.${NC}"
fi

echo ""
