<?php
// Path: public_html/.well-known/webfinger.php
header('Content-Type: application/jrd+json');
header('Access-Control-Allow-Origin: *');

$resource = $_GET['resource'] ?? null;

if (!$resource) {
    sendBadRequest("Missing 'resource' parameter.");
    exit;
}

// Handle 'acct:' resources (e.g., email addresses)
if (strpos($resource, 'acct:') !== false) {
    handleAcctResource($resource);
} else {
    sendBadRequest("Unsupported resource type.");
}

function handleAcctResource($resource)
{
    $email = str_replace('acct:', '', $resource);

    require_once '../inc/domainUsersList.php';
    /** @var array $users */

    $primaryEmail = null;
    $allAliases = [];

    foreach ($users as $user => $aliases) {
        if ($email === $user || in_array($email, $aliases)) {
            $primaryEmail = $user;
            $allAliases = $aliases;
            break;
        }
    }

    if (!$primaryEmail) {
        sendNotFoundResponse($resource);
        exit;
    }

    // Add the .ca version of the primary email to the aliases
    $allAliases[] = str_replace('@ocampan.com', '@ocampan.ca', $primaryEmail);

    // Remove the queried email to avoid duplication in the list
    $allAliases = array_diff($allAliases, [$email]);
    $allAliases = array_values($allAliases); // Reindex the array

    $response = [
        "subject" => "acct:" . htmlspecialchars($primaryEmail, ENT_QUOTES, 'UTF-8'),
        "aliases" => array_map(function ($alias) {
            return "acct:" . htmlspecialchars($alias, ENT_QUOTES, 'UTF-8');
        }, $allAliases),
        "links" => [
            [
                "rel" => "http://openid.net/specs/connect/1.0/issuer",
                "href" => "https://oauth.id.jumpcloud.com/"
            ]
        ]
    ];
    sendResponse(200, $response);
}

function sendResponse($status, $data)
{
    header("Status: $status");
    echo json_encode($data);
}

function sendNotFoundResponse($resource)
{
    $response = [
        "subject" => htmlspecialchars($resource, ENT_QUOTES, 'UTF-8'),
        "error" => "404 - Not Found"
    ];
    sendResponse(404, $response);
}

function sendBadRequest($message)
{
    $response = [
        "error" => "400 - Bad Request: " . $message
    ];
    sendResponse(400, $response);
}
