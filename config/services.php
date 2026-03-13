<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'microsoft_graph' => [
        'tenant_id' => env('MICROSOFT_GRAPH_TENANT_ID'),
        'client_id' => env('MICROSOFT_GRAPH_CLIENT_ID'),
        'client_secret' => env('MICROSOFT_GRAPH_CLIENT_SECRET'),
        'email_since' => env('MICROSOFT_GRAPH_EMAIL_SINCE'),
        'email_delta_enabled' => env('MICROSOFT_GRAPH_EMAIL_DELTA_ENABLED', true),
        'email_single_user' => env('MICROSOFT_GRAPH_EMAIL_SINGLE_USER'),
        'email_page_limit' => env('MICROSOFT_GRAPH_EMAIL_PAGE_LIMIT'),
        'email_debug' => env('MICROSOFT_GRAPH_EMAIL_DEBUG', false),
        'email_direct_match' => env('MICROSOFT_GRAPH_EMAIL_DIRECT_MATCH', false),
        'email_outbound_only' => env('MICROSOFT_GRAPH_EMAIL_OUTBOUND_ONLY', true),
        'calendar_single_user' => env('MICROSOFT_GRAPH_CALENDAR_SINGLE_USER'),
    ],

    'freedcamp' => [
        'api_key' => env('FREEDCAMP_API_KEY'),
        'api_secret' => env('FREEDCAMP_API_SECRET'),
        'base_url' => env('FREEDCAMP_BASE_URL', 'https://freedcamp.com/api/v1'),
    ],

    'claude' => [
        'api_key' => env('CLAUDE_API_KEY'),
        'model' => env('CLAUDE_MODEL', 'claude-sonnet-4-6'),
        'base_url' => env('CLAUDE_BASE_URL', 'https://api.anthropic.com'),
        'enabled' => env('CLAUDE_ENABLED', false),
        'timeout_seconds' => env('CLAUDE_TIMEOUT_SECONDS', 60),
        'connect_timeout_seconds' => env('CLAUDE_CONNECT_TIMEOUT_SECONDS', 10),
    ],

    'claude_sop' => [
        'projects' => env('CLAUDE_SOP_PROJECTS', ''),
        'limit' => env('CLAUDE_SOP_LIMIT', 25),
        'timeout_seconds' => env('CLAUDE_SOP_TIMEOUT_SECONDS', 900),
        'max_batches' => env('CLAUDE_SOP_MAX_BATCHES', 5),
    ],

    'airtable' => [
        'api_key' => env('AIRTABLE_API_KEY'),
        'base_id_pm' => env('AIRTABLE_BASE_ID_PM'),
        'allowed_divisions' => env('AIRTABLE_ALLOWED_DIVISIONS', ''),
        'allowed_clients' => env('AIRTABLE_ALLOWED_CLIENTS', ''),
        'allowed_client_domains' => env('AIRTABLE_ALLOWED_CLIENT_DOMAINS', ''),
        'allowed_client_emails' => env('AIRTABLE_ALLOWED_CLIENT_EMAILS', ''),
        'client_sources' => env('AIRTABLE_CLIENT_SOURCES', 'customers'),
    ],

    'airtable_pm_time' => [
        'projects' => env('AIRTABLE_PM_TIME_PROJECTS', ''),
        'year' => env('AIRTABLE_PM_TIME_YEAR'),
        'project_field' => env('AIRTABLE_PM_TIME_PROJECT_FIELD', 'Project name'),
        'date_field' => env('AIRTABLE_PM_TIME_DATE_FIELD', 'Date logged'),
        'timeout_seconds' => env('AIRTABLE_PM_TIME_TIMEOUT_SECONDS', 1200),
    ],

    'tip' => [
        'sync_scope' => env('TIP_SYNC_SCOPE', 'full'),
    ],

];
