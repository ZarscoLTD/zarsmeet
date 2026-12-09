# Zarsx Meet Community

Chat, voice and video calls, meetings with captions, recording and breakout rooms, mail and calendar - **self-hosted** on your own
server, so your conversations and files stay with you. Community edition 2.1.1 of Zarsx Meet by Zars Company (ZARSCO). Free to
use: no licence key and no fee (see LICENSE for the short terms). Only the basic needs; updated when needed. Improvements (pull
requests) are welcome.

## Features

**Chat**
- One-to-one and group chats, files and pictures, reactions, replies, edit and delete, search, unread counts, who is online.

**Calls and meetings**
- Voice and video calls from any chat; turn a voice call into video; screen sharing; mute, camera off, switch devices.
- Meetings with a link (guests can join from the browser), waiting room, live captions, recording, breakout rooms, raise hand,
  in-meeting chat; background blur.
- Calls connect peer to peer (WebRTC); signalling works by short polling, so **no websocket server** is needed.

**Mail and calendar**
- Mailboxes on your own domain (IMAP / SMTP of your mail server), read, write, folders and search; calendar with events and
  meeting invitations.

**Admin**
- Users and roles, white label (name, logo, colours), settings in the browser, an installer page for the first administrator.

## Requirements

- PHP **8.4** with the usual Laravel extensions (bcmath, ctype, curl, dom, fileinfo, gd, intl, mbstring, openssl, pdo_mysql,
  tokenizer, xml, zip), Composer 2
- MySQL 8 / MariaDB 10.6+ (or SQLite to try it out)
- Node.js 20+ to build the web assets
- A web server (nginx or Apache) with HTTPS - browsers allow camera and microphone only on https
- For calls between people behind strict networks: a TURN relay (for example coturn) - see below

## Install

    git clone https://github.com/ZarscoLTD/zarsmeet.git meet && cd meet
    composer install --no-dev --optimize-autoloader
    cp .env.example .env && php artisan key:generate
    # .env: APP_URL, DB_*, MAIL_* (your SMTP server), and the optional parts below
    php artisan migrate --seed
    npm ci && npm run build

Point the web server's document root to `public/`, then open `https://your-domain/install.php` once to create the first
administrator (or run `php artisan serve` just to try it).

**Scheduled jobs** (presence, missed calls, reminders) - one cron line:

    * * * * * cd /path/to/meet && php artisan schedule:run >> /dev/null 2>&1

**Background jobs** (mail sending, notifications): run a worker (`php artisan queue:work`, kept alive by systemd or Supervisor), or
set `QUEUE_CONNECTION=sync` in `.env` on a small server.

## Optional parts (.env)

| What | Keys | Notes |
|---|---|---|
| Calls through strict networks | `CALLS_TURN_URL`, `CALLS_TURN_USERNAME`, `CALLS_TURN_CREDENTIAL` | Your own TURN server (coturn); without it most home and office networks still work through STUN. |
| Push notifications | `FIREBASE_*` | Your own Firebase project (service account + web app keys). |
| Mail | `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD` | `MAIL_MAILER=log` only writes mail to the log. |
| AI meeting notes | your own Anthropic key | Summaries of meetings with captions. |

## Update

    git pull
    composer install --no-dev --optimize-autoloader
    php artisan migrate --force
    npm ci && npm run build
    php artisan optimize:clear

## Security

- Keep `APP_DEBUG=false` and `APP_ENV=production` on a live server; serve only `public/`.
- Use HTTPS everywhere (cameras and microphones need it).
- Back up the database and `storage/` regularly.
- Found a security problem? Please write to us privately (https://insights.zarsx.in/contact) instead of opening a public issue.

## Not included

The hosted Zarsx services (zarsx.in addresses, the managed TURN relay, Insights single sign-on, Exchange ActiveSync for phone mail
apps, signed updates) are not part of this edition.

## Want it ready to use?

Use the hosted Zarsx Meet at https://meet.zarsx.in - free for chat, calls and meetings, business mail from Rs 49 per user a month
(https://meet.zarsx.in/pricing). Every feature, signed updates and help from our team, nothing to install.

## People also search for

Free video conferencing software, self-hosted video meetings, Zoom alternative, Google Meet alternative, Microsoft Teams alternative,
team chat app, Slack alternative, self-hosted chat server, video calling with recording and captions, Laravel video conferencing,
business mail and calendar server, free meeting software for schools and offices.

All Zarsx products: https://insights.zarsx.in/products
