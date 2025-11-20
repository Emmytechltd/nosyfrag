#!/bin/bash

# Nosyfrag E-Commerce Setup Script
# This script sets up the database and initial configuration

echo "=========================================="
echo "Nosyfrag E-Commerce Setup"
echo "=========================================="
echo ""

# Create required directories
echo "Creating directories..."
mkdir -p assets/uploads
mkdir -p assets/images
mkdir -p logs
chmod 755 assets/uploads
chmod 755 logs
echo "✓ Directories created"

# Database setup
echo ""
echo "=========================================="
echo "Database Setup"
echo "=========================================="
echo ""
echo "Enter MySQL host (default: localhost):"
read -r DB_HOST
DB_HOST=${DB_HOST:-localhost}

echo "Enter MySQL username (default: root):"
read -r DB_USER
DB_USER=${DB_USER:-root}

echo "Enter MySQL password (default: empty):"
read -rs DB_PASS
DB_PASS=${DB_PASS:-}

echo ""
echo "Enter database name (default: nosyfrag_db):"
read -r DB_NAME
DB_NAME=${DB_NAME:-nosyfrag_db}

# Update config file
sed -i "s/define('DB_HOST', .*/define('DB_HOST', '$DB_HOST');/" includes/config.php
sed -i "s/define('DB_USER', .*/define('DB_USER', '$DB_USER');/" includes/config.php
sed -i "s/define('DB_PASS', .*/define('DB_PASS', '$DB_PASS');/" includes/config.php
sed -i "s/define('DB_NAME', .*/define('DB_NAME', '$DB_NAME');/" includes/config.php

echo "✓ Configuration updated"

# Business information
echo ""
echo "=========================================="
echo "Business Information"
echo "=========================================="
echo ""
echo "Enter business email (default: info@nosyfrag.com):"
read -r BUSINESS_EMAIL
BUSINESS_EMAIL=${BUSINESS_EMAIL:-info@nosyfrag.com}

echo "Enter business phone (default: +234 (701) 234-5678):"
read -r BUSINESS_PHONE
BUSINESS_PHONE=${BUSINESS_PHONE:-+234 (701) 234-5678}

sed -i "s|define('BUSINESS_EMAIL', .*|define('BUSINESS_EMAIL', '$BUSINESS_EMAIL');|" includes/config.php
sed -i "s|define('BUSINESS_PHONE', .*|define('BUSINESS_PHONE', '$BUSINESS_PHONE');|" includes/config.php

echo "✓ Business information updated"

# Payment gateway setup
echo ""
echo "=========================================="
echo "Payment Gateway Setup"
echo "=========================================="
echo ""
echo "Enter Paystack Public Key (optional - press Enter to skip):"
read -r PAYSTACK_PUBLIC_KEY
if [ ! -z "$PAYSTACK_PUBLIC_KEY" ]; then
    sed -i "s/define('PAYSTACK_PUBLIC_KEY', .*/define('PAYSTACK_PUBLIC_KEY', '$PAYSTACK_PUBLIC_KEY');/" includes/config.php
fi

echo "Enter Paystack Secret Key (optional - press Enter to skip):"
read -r PAYSTACK_SECRET_KEY
if [ ! -z "$PAYSTACK_SECRET_KEY" ]; then
    sed -i "s/define('PAYSTACK_SECRET_KEY', .*/define('PAYSTACK_SECRET_KEY', '$PAYSTACK_SECRET_KEY');/" includes/config.php
fi

echo "✓ Payment gateway keys added"

echo ""
echo "=========================================="
echo "Setup Complete!"
echo "=========================================="
echo ""
echo "Next steps:"
echo "1. Create the database: nosyfrag_db"
echo "2. Import sample data using import.sql"
echo "3. Update product images in assets/images/"
echo "4. Test the website: php -S localhost:8000"
echo ""
echo "For WordPress integration, follow the README.md"
echo ""
