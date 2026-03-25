#!/bin/bash

set -e

BASE_URL="http://localhost"
MASTER_EMAIL="master@example.com"
MASTER2_EMAIL="master2@example.com"
MASTER_PASSWORD="password"

echo "=== Race Condition Test for Request Take ==="
echo "Testing parallel requests to take the same assigned request"
echo

# Create test request using artisan tinker
echo "Creating test request with status 'assigned'..."
REQUEST_ID=$(vendor/bin/sail artisan tinker --execute="
    \$request = App\Models\Request::create([
        'clientName' => 'Race Test Client',
        'phone' => '+7(999)999-99-99',
        'address' => 'Race Test Address',
        'problemText' => 'Race condition test',
        'status' => 'assigned',
        'assignedTo' => null
    ]);
    echo \$request->id;
" 2>&1 | grep -o '[0-9]\+$' | tail -1)

if [ -z "$REQUEST_ID" ]; then
    echo "❌ Failed to create test request"
    exit 1
fi

echo "✅ Created request ID: $REQUEST_ID"
echo

# Function to login and get cookies for a specific attempt
login_for_attempt() {
    local attempt_num=$1
    local cookie_file="cookies_$attempt_num.txt"

    local email
    if [ "$attempt_num" -eq 1 ]; then
        email="$MASTER_EMAIL"
    else
        email="$MASTER2_EMAIL"
    fi

    echo "Attempt $attempt_num: Logging in as $email..." > "login_$attempt_num.log"

    # Get CSRF token first
    CSRF_TOKEN=$(curl -s -c "$cookie_file" -b "$cookie_file" "$BASE_URL/login" | grep -o 'name="_token" value="[^"]*"' | sed 's/.*value="\([^"]*\)".*/\1/')

    if [ -z "$CSRF_TOKEN" ]; then
        echo "Attempt $attempt_num: Failed to get CSRF token" >> "login_$attempt_num.log"
        return 1
    fi

    # Login
    LOGIN_RESPONSE=$(curl -s -c "$cookie_file" -b "$cookie_file" \
        -X POST "$BASE_URL/login" \
        -H "Content-Type: application/x-www-form-urlencoded" \
        -d "_token=$CSRF_TOKEN&email=$email&password=$MASTER_PASSWORD")

    if ! curl -s -b "$cookie_file" "$BASE_URL/dashboard" | grep -q "dashboard"; then
        echo "Attempt $attempt_num: Login failed" >> "login_$attempt_num.log"
        return 1
    fi

    echo "Attempt $attempt_num: Login successful" >> "login_$attempt_num.log"
    echo "$cookie_file"
}

# Function to make a take request
make_take_request() {
    local request_id=$1
    local attempt_num=$2

    local cookie_file=$(login_for_attempt "$attempt_num")
    if [ $? -ne 0 ]; then
        echo "Attempt $attempt_num: Login failed"
        return 1
    fi

    echo "Attempt $attempt_num: Taking request $request_id..."

    # Get CSRF token for the take action
    CSRF_TOKEN=$(curl -s -b "$cookie_file" "$BASE_URL/dashboard/requests/my" | grep -o 'name="_token" value="[^"]*"' | sed 's/.*value="\([^"]*\)".*/\1/' | head -1)

    if [ -z "$CSRF_TOKEN" ]; then
        echo "Attempt $attempt_num: Failed to get CSRF token"
        return 1
    fi

    # Make the take request the same way a Laravel form does:
    # POST + _method=PUT + CSRF token
    RESPONSE=$(curl -s -L -c "$cookie_file" -b "$cookie_file" \
        "$BASE_URL/dashboard/requests/$request_id/take" \
        -H "Content-Type: application/x-www-form-urlencoded" \
        --data "_method=PUT&_token=$CSRF_TOKEN")
    
    if [ "$VERBOSE" = "1" ]; then
        echo "Response preview:"
        echo "$RESPONSE" | head -20
    fi

    # Check if the response contains success or error messages
    if echo "$RESPONSE" | grep -q "взята в работу"; then
        echo "Attempt $attempt_num: SUCCESS - Request taken"
        return 0
    elif echo "$RESPONSE" | grep -q "Не удалось взять заявку"; then
        echo "Attempt $attempt_num: FAILED - Request already taken"
        return 1
    else
        echo "Attempt $attempt_num: UNEXPECTED response"
        echo "Response preview:"
        echo "$RESPONSE" | head -10
        return 2
    fi
}

# Main test
echo "=== Starting Race Condition Test ==="
echo "Making 2 parallel requests to take request $REQUEST_ID"
echo

# Run two requests in parallel
make_take_request "$REQUEST_ID" 1 &
PID1=$!

make_take_request "$REQUEST_ID" 2 &
PID2=$!

# Wait for both to complete
wait $PID1
RESULT1=$?

wait $PID2
RESULT2=$?

echo
echo "=== Test Results ==="

SUCCESS_COUNT=$(( (RESULT1 == 0 ? 1 : 0) + (RESULT2 == 0 ? 1 : 0) ))
FAILURE_COUNT=$(( (RESULT1 == 1 ? 1 : 0) + (RESULT2 == 1 ? 1 : 0) ))

echo "Successful takes: $SUCCESS_COUNT"
echo "Failed takes: $FAILURE_COUNT"

if [ -f "login_1.log" ]; then
    echo
    echo "Login 1 details:"
    cat "login_1.log"
fi
if [ -f "login_2.log" ]; then
    echo
    echo "Login 2 details:"
    cat "login_2.log"
fi

FINAL_STATUS=$(vendor/bin/sail artisan tinker --execute="
    \$r = App\Models\Request::find($REQUEST_ID);
    echo \$r->status . '|' . \$r->assignedTo;
" 2>&1 | tail -1)

STATUS=$(echo "$FINAL_STATUS" | cut -d'|' -f1)
ASSIGNED=$(echo "$FINAL_STATUS" | cut -d'|' -f2)

if [ "$STATUS" = "in_progress" ] && [ -n "$ASSIGNED" ] && [ "$ASSIGNED" != "null" ]; then
    echo "✅ TEST PASSED: One request succeeded (assignedTo=$ASSIGNED)"
else
    echo "❌ TEST FAILED: Unexpected state (status=$STATUS, assignedTo=$ASSIGNED)"
fi



# Cleanup
echo
echo "Cleaning up test request..."
vendor/bin/sail artisan tinker --execute="App\Models\Request::find($REQUEST_ID)?->delete();" 2>/dev/null

rm -f cookies_*.txt login_*.log cookies_dispatcher.txt

echo
echo "Test completed with exit code: $EXIT_CODE"
exit $EXIT_CODE
