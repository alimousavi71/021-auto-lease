# Crisp Chat Integration

This document explains how to set up and use the Crisp chat integration on your auto lease website.

## What is Crisp?

Crisp is a customer messaging platform that provides real-time chat functionality for websites. It allows you to communicate directly with your customers and potential clients.

## Features

-   **Real-time chat**: Instant messaging with customers
-   **Mobile responsive**: Works on all devices
-   **File sharing**: Send and receive images and documents
-   **Chat history**: Keep track of all conversations
-   **Analytics**: Monitor chat performance and customer engagement
-   **Multi-language support**: Support customers in different languages

## Setup Instructions

### 1. Get Your Crisp Website ID

1. Go to [Crisp Dashboard](https://app.crisp.chat/)
2. Sign up or log in to your account
3. Navigate to **Settings** > **Website Settings**
4. Copy your **Website ID** (it looks like: `xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx`)

### 2. Configure in Admin Panel

1. Log in to your admin panel at `/admin`
2. Go to **Settings** > **Integrations**
3. Enter your Crisp Website ID in the "Crisp Website ID" field
4. Toggle "Enable Crisp Chat" to enable the chat widget
5. Click "Save Settings"

### 3. Test the Integration

1. Visit your website
2. You should see a chat widget in the bottom-right corner
3. Click on it to test the chat functionality
4. Send a test message from the Crisp dashboard to verify it's working

## Admin Panel Features

The integration includes a dedicated admin page at `/admin/integration-settings` with:

-   **Crisp Website ID field**: Enter your unique website identifier
-   **Enable/Disable toggle**: Turn the chat widget on or off
-   **Instructions section**: Step-by-step setup guide
-   **Features list**: Overview of available functionality

## How It Works

The Crisp script is automatically loaded on all pages of your website when:

1. A Crisp Website ID is configured in the admin panel
2. The integration is enabled

The chat widget will appear in the bottom-right corner of your website, allowing customers to start conversations with you.

## Customization

You can customize the Crisp chat widget appearance and behavior through the Crisp dashboard:

-   **Colors and branding**: Match your website's design
-   **Welcome messages**: Set custom greetings
-   **Operating hours**: Define when you're available
-   **Auto-responders**: Set up automatic replies
-   **Team members**: Add multiple agents

## Support

If you need help with the Crisp integration:

1. Check the [Crisp Documentation](https://docs.crisp.chat/)
2. Contact Crisp support through their dashboard
3. For technical issues with the integration, check the Laravel logs

## Security

The integration is secure and follows best practices:

-   Website ID is stored securely in the database
-   Script only loads when enabled
-   No sensitive data is transmitted to Crisp
-   HTTPS is required for production use

## Troubleshooting

### Chat widget not appearing

-   Check that the Crisp Website ID is correctly entered
-   Verify the integration is enabled in admin panel
-   Clear browser cache and refresh the page
-   Check browser console for JavaScript errors

### Messages not being received

-   Verify your Crisp account is active
-   Check that you're logged into the Crisp dashboard
-   Ensure your website is accessible from the internet
-   Check Crisp dashboard for any account issues
