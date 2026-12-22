=== Awin Publisher MasterTag ===
Contributors: awinglobal
Tags: awin, affiliate marketing, Publisher MasterTag, convert a link, ai visibility
Requires at least: 5.3
Requires PHP: 7.0
Tested up to: 7.2
Stable tag: 2.0.1
License: GPLv2
License URI: http://www.gnu.org/licenses/gpl-2.0.html

The Awin Publisher MasterTag allows you to access and enable technology from Awin and our partners, and reports AI bot visits to Awin.

== Description ==

= What is the Publisher MasterTag ? =
The Publisher MasterTag is Awin’s proprietary JavaScript tag that connects you to the latest tracking and a variety of both first and third party technologies designed to boost your conversion rates and help you earn more commission.

Awin tools, free to use through the Publisher MasterTag:

Tracking Optimisation – stay up to date, always using the latest version of our tracking technology. The plugin includes Bounceless Tracking which removes the network redirect typically seen in most affiliate journeys. This makes user journeys quicker, conversion rates higher and  futureproofs tracking as it remains unaffected by current browser privacy and security trends. 

Convert-a-link - created for publishers to make the process of creating tracked affiliate links as easy as possible. This means that you can just add a standard link to your site and if this is going to one of the advertisers on the Awin network then it will ensure that this is tracked, allowing you to earn commission should the user end up making a purchase. Convert-a-Link also facilitates relationships and as soon as you send traffic to an Awin advertiser a program membership request is created. This makes it even easier as you no longer have to search and apply for advertisers to promote.

adMission – the first open, affiliate disclosure tool. adMission can be setup to work with any network or monetised link, offering page level and link level disclosure. This helps publishers comply to their relevant regulatory guidelines and ensure commercial relationships are being disclosed as required.

AI Visibility – reports visits from AI bots and crawlers (such as GPTBot or ClaudeBot) to Awin, so you can see how AI assistants discover and use your content. It runs automatically once your Publisher ID is saved, with no further setup, and can be turned off at any time on the settings page. Pages are never slowed down: the report is sent in the background after the page has been served.

Depending on your region, Awin has multiple third party technologies available to use. Some of these third party tools may require a fee or a commission split to use. Full details can be found in the Awin interface or wiki.

= How do I use it? =

Once the plugin is installed you will need to add your publisher ID in the settings page. Once done you will also need to visit the Publisher MasterTag page on the Awin interface to turn on the plugins you wish to use, no further installation is necessary.

= What pre-requisites are there for using this service? =

You have to be registered as a publisher on the Awin platform so that we can track sales generated from your site and attribute them to your publisher account. Sign up is a simple process which you can do here – https://ui.awin.com/affiliate-signup/account-details

All sign-ups are vetted by our compliance team and as such, after signup, there is a small delay before you are accepted as an Awin publisher.

= Who are Awin? =

With twenty years of experience, our network offers a global community of people, technology and business intelligence insights. No matter what type of partner, level of service, or tools your business needs, Awin provides solutions to drive sustainable growth.

Part of the Axel Springer and United Internet Groups, with ShareASale and Commission Factory, Awin’s global affiliate network is powered by 15 offices worldwide, over 1,000 employees, 211,000 contributing publishers and 15,200 advertisers.

Connecting businesses with customers around the world across the retail, telecommunications, travel and finance verticals, Awin generated €11.1 billion in revenue for its advertisers and €818 million for its publishers in the last financial year.

= Further Information =

For more information on the Publisher MasterTag the following may be useful:

<li> Wiki link - https://wiki.awin.com/index.php/Publisher-MasterTag </li>
<li> Company website – http://www.awin.com  </li>

== External services ==

This plugin connects to Awin services. You need an Awin publisher account to use it.

Use of these services is subject to the Awin Publisher Terms: https://www.awin.com/gb/publisher-terms

* Publisher MasterTag script, loaded on every front-end page from https://www.dwin2.com/pub.{publisherId}.min.js. Sent: your Publisher ID, the plugin version and the WordPress version.
* AI bot list, downloaded from https://awin1.com/ai-bot-useragents.json every 6 hours. Sent: your Publisher ID.
* AI visibility events, sent to https://api.awin.com only when a request's User-Agent matches a known AI bot. Sent: your Publisher ID, the site's domain, the requested URL including its path but without the query string, the Referer header including its path but without the query string, request method, response status code, the bot's User-Agent and Origin header, the bot's IP address (hashed by Awin before storage), the matched bot name and the plugin version. Other requests are not reported.

The bot list download and AI visibility events also carry WordPress's standard User-Agent header, which includes your WordPress version and site address.

The AI bot list download and AI visibility events stop when "Report AI bot visits to Awin" is unticked on the settings page. It is ticked by default.

== Installation ==

<li style="margin: 0px; padding: 0px;">
  Download the plugin
</li>
<li style="margin: 0px; padding: 0px;">
  Simply go under the Plugins page, then click on Add new and select the plugin's .zip file
</li>
<li style="margin: 0px; padding: 0px;">
  Alternatively you can extract the contents of the zip file directly to your wp-content/plugins/ folder
</li>
<li style="margin: 0px; padding: 0px;">
  Finally, just go under Plugins and activate the plugin
</li>
<li style="margin: 0px; padding: 0px;">
  Or install directly from the plugin directory
</li>
== Frequently Asked Questions ==

**What does this plugin do?**

This plugin adds the Publisher MasterTag JavaScript to the bottom of your WordPress page. You need to ensure you add your Publisher ID in to the plugin settings so that this is also added in to the tag.

**What do I need to do start using the Publisher MasterTag?**

You need to have an active Awin account.

**What if I have already installed the old Convert-a-Link plugin?**

This is the same piece of JavaScript so you would already have the Publisher MasterTag installed. To use Convert-a-Link you would need to make sure you have turned it on in the Publisher MasterTag page of the Awin interface.

== Screenshots ==
1. Step one: Turn on a plugin inside of your Publisher MasterTag Settings under "Toolbox" > "Links & Tools"
2. Step two: Enter your publisher ID and save

== Changelog ==

= 2.0.1 =
- AI Visibility no longer reports WordPress system URLs, such as the REST API, feeds, sitemaps, embeds, and login, cart and checkout pages. Only visits to content pages are reported.

= 2.0.0 =
- Added AI Visibility. The plugin now reports visits from known AI bots and crawlers, such as GPTBot and ClaudeBot, to Awin. It starts automatically once a Publisher ID is saved and can be turned off at any time on the plugin's settings page.
- Only requests from known AI bots are reported. Visits from regular browsers are not, and URLs are sent without query strings.
- Reports are sent in the background after the page has been served, so page load times are not affected.
- Added an AI Visibility status section to the settings page.
- Uninstalling the plugin now removes all of its settings.
- Requires WordPress 5.3 and PHP 7.0. Tested with 7.2.

= 1.8.5 =
- Added version query parameters to MasterTag URL (?v=wp_{wordpress_version}&wpp_{plugin_version})
- Tested with 6.9.4

= 1.8.4 =
- Added wp_enqueue_script to load the script in the footer

= 1.8.3 =
- Tested with 6.7.2

= 1.8.2 =
- Removed deprecated code

= 1.8 =
- Changed author to awinglobal

= 1.7 =
- Tested with 6.0.1

= 1.6 =
- Tested with 5.6
- Name and description changes

= 1.5 =
- Tested with 5.5.1
- Text changes

= 1.2 =
- Tested with 4.9

= 1.1 =
- Re-branding Affiliate Window to Awin

== Upgrade Notice ==
= 2.0.1 =
AI Visibility now reports visits to content pages only and skips WordPress system URLs.

= 2.0.0 =
Adds AI Visibility, which reports visits from known AI bots to Awin. On by default; you can turn it off on the plugin's settings page. Requires WordPress 5.3 and PHP 7.0.
