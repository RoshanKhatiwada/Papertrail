# Text to PDF Converter

## Project Overview

A PHP-based web application that converts plain text (.txt) files into PDF documents using the FPDF library. The project demonstrates server-side programming, file handling, input validation and dynamic document generation.

## Live Demo

[Try the Text to PDF Converter](https://roshan-khatiwada.site.je/Text_2_PDF/)

## Features

- Upload and convert text files into PDF documents.
- Automatic page numbering.
- Multi-page PDF generation.
- File extension and size validation.
- Temporary file processing.
- Error handling for invalid uploads.
- Cross-platform compatibility.

## Technologies Used

- HTML
- CSS
- PHP
- FPDF Library
- Git and GitHub
- InfinityFree Hosting

## How It Works

1. The user selects a .txt file.
2. PHP validates the uploaded file.
3. The application reads the text content from the temporary file.
4. FPDF generates a formatted PDF document.
5. The generated PDF is displayed in the browser and can be downloaded.

## Installation and Local Setup

### Prerequisites

- PHP 8 or later
- Git
- Web browser

### Setup Instructions

1. Clone this repository.
2. Navigate to the project directory.
3. Start the PHP development server using:

       php -S localhost:8000

4. Open http://localhost:8000 in your browser.
5. Upload a text file and convert it into a PDF.

## Challenges and Improvements

- Replaced hardcoded Windows file paths with platform-independent file handling.
- Updated the FPDF library to address PHP 8 compatibility issues.
- Improved file validation and error handling.
- Eliminated unnecessary permanent storage of uploaded files.
- Deployed the application to a live PHP hosting environment.

## Skills Demonstrated

- PHP development
- Server-side programming
- File handling and validation
- Third-party library integration
- Debugging and troubleshooting
- Dependency management
- Version control
- Web application deployment

## Future Improvements

- Drag-and-drop file upload.
- Custom font size and styling options.
- PDF document customisation.
- Improved user interface.
- Unicode and multilingual text support.

## Author

**Roshan Khatiwada**

[GitHub Profile](https://github.com/roshankhatiwada)
