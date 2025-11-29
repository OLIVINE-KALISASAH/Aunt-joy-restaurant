#!/bin/bash

##############################################################################
# Aunt Joy's Restaurant - Automated Setup Script
# This script creates the complete project structure
##############################################################################

echo "=========================================="
echo "Aunt Joy's Restaurant Setup"
echo "=========================================="
echo ""

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Check if running in correct directory
if [ ! -f "SETUP.sh" ]; then
    echo -e "${RED}Error: Please run this script from the project root directory${NC}"
    exit 1
fi

echo -e "${YELLOW}Creating project structure...${NC}"

# Create main directories
mkdir -p config
mkdir -p controllers/{auth,customer,admin,sales,manager}
mkdir -p views/{templates,auth,customer,admin,sales,manager}
mkdir -p assets/{css,js,images/meals}
mkdir -p database

echo -e "${GREEN}✓ Directories created${NC}"

# Set permissions
echo -e "${YELLOW}Setting permissions...${NC}"

chmod 755 aunt_joy
chmod 755 assets/images/meals
chmod 755 -R views
chmod 755 -R controllers
chmod 644 -R assets/css
chmod 644 -R assets/js

echo -e "${GREEN}✓ Permissions set${NC}"

# Create placeholder images
echo -e "${YELLOW}Creating placeholder meal images...${NC}"

cd assets/images/meals

# List of meal images needed
meals=("burger" "pizza" "chicken" "chicken-burger" "pepperoni-pizza" "fried-rice" "wings" "veggie-burger" "biryani" "coke" "cake" "ice-cream")

for meal in "${meals[@]}"; do
    # Create a simple placeholder using ImageMagick (if available)
    if command -v convert &> /dev/null; then
        convert -size 800x600 xc:lightgray -pointsize 40 -draw "text 250,300 '$meal'" "$meal.jpg" 2>/dev/null
    else
        # Create empty file as placeholder
        touch "$meal.jpg"
    fi
done

cd ../../..

echo -e "${GREEN}✓ Placeholder images created${NC}"

# File checklist
echo ""
echo "=========================================="
echo "File Checklist - Copy these files:"
echo "=========================================="
echo ""

cat << 'EOF'
Root Files:
✓ index.php

Config:
✓ config/db.php

Controllers:
✓ controllers/auth/login.php
✓ controllers/auth/register.php
✓ controllers/auth/logout.php
✓ controllers/customer/get_meals.php
✓ controllers/customer/place_order.php
✓ controllers/customer/get_orders.php
✓ controllers/admin/save_meal.php
✓ controllers/admin/delete_meal.php
✓ controllers/admin/save_user.php
✓ controllers/admin/delete_user.php
✓ controllers/admin/get_users.php
✓ controllers/sales/get_orders.php
✓ controllers/sales/update_status.php
✓ controllers/manager/get_report.php
✓ controllers/manager/export_pdf.php
✓ controllers/manager/export_excel.php

Views:
✓ views/templates/header.php
✓ views/templates/footer.php
✓ views/templates/sidebar.php
✓ views/auth/login.php
✓ views/auth/register.php
✓ views/auth/profile.php
✓ views/customer/menu.php
✓ views/customer/cart.php
✓ views/customer/orders.php
✓ views/admin/dashboard.php
✓ views/admin/meals.php
✓ views/admin/users.php
✓ views/sales/dashboard.php
✓ views/manager/dashboard.php

Assets:
✓ assets/css/style.css
✓ assets/css/auth.css
✓ assets/css/customer.css
✓ assets/css/dashboard.css
✓ assets/js/main.js
✓ assets/js/auth.js
✓ assets/js/cart.js
✓ assets/js/admin-dashboard.js

Database:
✓ database/schema.sql

Total: 42 files + images
EOF

echo ""
echo "=========================================="
echo "Next Steps:"
echo "=========================================="
echo ""
echo "1. Import database:"
echo "   mysql -u root -p < database/schema.sql"
echo ""
echo "2. Update config/db.php with your database credentials"
echo ""
echo "3. Copy all PHP, CSS, and JS files to their directories"
echo ""
echo "4. Add real meal images to assets/images/meals/"
echo ""
echo "5. Visit: http://localhost/aunt_joy/"
echo ""
echo "Default Login:"
echo "   Admin: admin@auntjoys.com / admin123"
echo "   Sales: sales@auntjoys.com / admin123"
echo "   Manager: manager@auntjoys.com / admin123"
echo ""
echo -e "${GREEN}Setup complete! 🎉${NC}"
echo ""