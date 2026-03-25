# Как запустить проект

```bash
cp .env.review .env
alias sail='sh $([ -f sail ] && echo sail || echo vendor/bin/sail)'
sail up -d
sail composer install
sail npm install
sail npm run build
sail artisan migrate
sail artisan db:seed
```

[проект](http://127.0.0.1/login)

## Тестовые пользователи

- email - dispatcher@example.com, password - password
- email - master@example.com, password - password
- email - master2@example.com, password - password

## Как проверить “гонку”

### Using Bash Script

Run the provided `race_test.sh` script to test race conditions:

```bash
./race_test.sh
```

**What it does:**
- Logs in as a master user
- Finds an assigned request
- Makes 2 parallel requests to take the same request
- Verifies that only 1 request succeeds (race condition handled)

**Requirements:**
- Application must be running on `http://localhost`
- At least one request with status "assigned" must exist
- Master user must be available for login

**Expected output:**
```
=== Race Condition Test for Request Take ===
Testing parallel requests to take the same assigned request

Logging in as master...
Login successful
Looking for an assigned request...
Found assigned request ID: 123

=== Starting Race Condition Test ===
Making 2 parallel requests to take request 123

Attempt 1: Taking request 123...
Attempt 1: SUCCESS - Request taken (HTTP 302)
Attempt 2: Taking request 123...
Attempt 2: FAILED - Request already taken (HTTP 302)

=== Test Results ===
Successful takes: 1
Failed takes: 1
✅ TEST PASSED: Race condition handled correctly!
   One request succeeded, one failed as expected.
```

### Manual Testing with cURL

You can also test manually using two terminal windows:

**Terminal 1:**
```bash
curl -X PUT http://localhost/dashboard/requests/123/take \
  -H "Cookie: session_cookie_here" \
  -d "_token=csrf_token_here"
```

**Terminal 2 (run simultaneously):**
```bash
curl -X PUT http://localhost/dashboard/requests/123/take \
  -H "Cookie: session_cookie_here" \
  -d "_token=csrf_token_here"
```

One request should succeed, the other should fail with an error message.

Create a PHP script `test_concurrent.php` in the project root: