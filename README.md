# WPL Community

WordPress plugin powering the [WordPress Lancaster](https://localmeet.io/group/wordpress-lancaster) community site. Pairs with the [wordpress-lancaster](https://github.com/austinginder/wordpress-lancaster) theme.

## What it provides

- **Meetup Topics** custom post type — title + month label ("July 2026"), ordered via menu order
- **WordCamps** custom post type — year (title) + note (excerpt), ordered via menu order
- **Settings → Lancaster Community** — accent color (4 presets), WordCamp banner toggle, venue photo (media picker), LocalMeet + directions URLs
- **Next-meetup scheduling** — computes the third Thursday of the month in the site timezone, rolling to next month once it passes (meetup day itself counts as upcoming)
- **Seed content** on activation so a fresh install renders complete

## Template helpers

`wpl_accent()`, `wpl_show_wordcamp_banner()`, `wpl_localmeet_url()`, `wpl_directions_url()`, `wpl_venue_photo_id()`, `wpl_next_meetup_date()`, `wpl_next_meetup_short()`, `wpl_recent_topics( $count )`, `wpl_wordcamps()`

## License

MIT
