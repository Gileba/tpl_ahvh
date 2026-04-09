#!/bin/bash

##
# Build script for [Template Name] Joomla Template
# Creates a distributable ZIP package from the src directory
##

# Color codes for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Configuration
TEMPLATE_NAME="tpl_[template_name]"
SRC_DIR="src"
BUILD_DIR="build"
OUTPUT_FILE="${TEMPLATE_NAME}.zip"

echo -e "${GREEN}==================================${NC}"
echo -e "${GREEN}[Template Name] Template Build Script${NC}"
echo -e "${GREEN}==================================${NC}"
echo ""

# Check if src directory exists
if [ ! -d "$SRC_DIR" ]; then
    echo -e "${RED}Error: Source directory '$SRC_DIR' not found!${NC}"
    exit 1
fi

# Remove old build files
echo -e "${YELLOW}Cleaning up old build files...${NC}"
rm -f "${OUTPUT_FILE}"

# Create the ZIP file
echo -e "${YELLOW}Creating package from source files...${NC}"
cd "$SRC_DIR" || exit 1

zip -r "../${OUTPUT_FILE}" . \
    -x "*.git*" \
    -x "*.DS_Store" \
    -x "*.nova/*" \
    -x "*node_modules/*" \
    -x "*.zip" \
    -x "*~" \
    -x "*.bak" \
    -x "*.tmp" \
    -x "*.swp"

cd ..

# Check if ZIP was created successfully
if [ -f "${OUTPUT_FILE}" ]; then
    FILE_SIZE=$(du -h "${OUTPUT_FILE}" | cut -f1)
    echo ""
    echo -e "${GREEN}✓ Package created successfully!${NC}"
    echo -e "${GREEN}  File: ${OUTPUT_FILE}${NC}"
    echo -e "${GREEN}  Size: ${FILE_SIZE}${NC}"
    echo ""
    echo -e "${YELLOW}You can now install this package in Joomla via:${NC}"
    echo -e "${YELLOW}System → Install → Extensions → Upload Package File${NC}"
    echo ""
else
    echo -e "${RED}✗ Error: Failed to create package${NC}"
    exit 1
fi

exit 0

