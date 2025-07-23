# Running Tests

This document provides instructions on how to run the tests for the mtendersapi project.

## Prerequisites

- PHP 7.4 or higher
- Composer dependencies installed
- Database configured and migrated
- At least one bidbond record in the database
- Signature records in the database

## Running All Tests

To run all tests, use the following command from the project root:

```bash
php artisan test
```

## Running Specific Tests

To run a specific test class, use the following command:

```bash
php artisan test --filter=BidbondTemplateTest
```

To run a specific test method, use the following command:

```bash
php artisan test --filter=BidbondTemplateTest::testBidbondGeneration
```

## Bidbond Template Test

The `BidbondTemplateTest` class tests the generation of bidbonds from templates. It includes the following test methods:

1. `testBidbondGeneration()` - Tests that a bidbond can be generated from a template and saved as a PDF.
2. `testSignaturesRendering()` - Tests that signatures exist and are accessible.
3. `testBondTemplateLayout()` - Tests that the bond-templates layout has the necessary CSS for signatures and QR code.

### Test Requirements

For the bidbond template tests to run successfully, you need:

1. At least one bidbond record in the database
2. Signature records with types 'signature1' and 'signature2'
3. The signature files must exist in the public directory

If these requirements are not met, the tests will be skipped with appropriate messages.

## Troubleshooting

If you encounter issues running the tests:

1. Make sure your database is properly configured and contains the necessary data
2. Check that the signature files exist in the correct location
3. Ensure the requests directory is writable by the web server
4. Check the Laravel log files for any errors
