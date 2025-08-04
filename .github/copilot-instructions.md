<!-- Use this file to provide workspace-specific custom instructions to Copilot. For more details, visit https://code.visualstudio.com/docs/copilot/copilot-customization#_use-a-githubcopilotinstructionsmd-file -->

# PDF to Text Conversion Project Instructions

This is a PHP project for testing multiple PDF to text conversion libraries in a Docker environment.

## Project Structure
- `src/`: PHP source code
- `input/`: Directory for PDF files to be processed
- `output/`: Directory for converted text files
- `logs/`: Directory for application logs
- `vendor/`: Composer dependencies (auto-generated)

## Libraries Used
- **smalot/pdfparser**: Pure PHP PDF parser
- **poppler-utils**: System-level PDF tools (pdftotext)
- **ImageMagick**: Image processing for PDF to image conversion
- **monolog/monolog**: Logging framework

## Key Classes
- `Pdf2Text\Logger`: Logging wrapper around Monolog
- `Pdf2Text\PdfConverter`: Main conversion logic with multiple library support

## Development Guidelines
- Use PHP 8.1 features and typing
- Follow PSR-4 autoloading standards
- Add proper error handling for all PDF operations
- Log all conversion attempts and results
- Support batch processing of multiple PDF files

## Docker Environment
- Based on PHP 8.1 CLI
- Includes system dependencies for PDF processing
- Mounted volumes for input, output, and logs directories
