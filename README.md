Brevo (ex SendInBlue) for Thelia
===
Author: 
- Chabreuil Antoine <achabreuil@openstudio.fr>

This module keep a Brevo contact list of your choice synchronized whith the newsletter subscriptions and unsubscriptions 
on your shop :

- When a user subscribe to your newsletter on your shop, it is automatically added to the Brevo contact list.

- When a user unsubscribe from your list, it is also deleted from the Brevo contact list. The user is nor deleted from Brevo contacts, but is only removed from the contact list.

Since 2.0, the module also tracks the cart of logged-in customers (item added, updated or removed, cart cleared) and
sends the completed orders to Brevo e-commerce / Marketing Automation. Tracking is skipped until both the API key and the
Marketing Automation key (`automation_key` field of the configuration screen) are filled in. A tracking error is logged
as a warning and never breaks the customer's page.

The module is based on the [APIv3 Documentation of Brevo](https://developers.brevo.com/docs).

0. Prerequisites

You must have a Brevo account and have created a newsletter list.

You'll also need your API key, and your Marketing Automation key for the cart and order tracking. You'll find them in your Brevo account. 
 
1. Installation

There is two ways to install the brevo module:
- Download the zip archive of the file, import it from your backoffice or extract it in ```thelia/local/modules```
- require it with composer:
```
"require": {
    "thelia/brevo-module": "^2.0"
}
```
    
Then go to the configuration panel, give your API key and your contact list id. Fill in the Marketing Automation key to enable the cart and order tracking.

Save and you're done !