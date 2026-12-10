# Embed Browser Games by Games I Know (WordPress plugin)

Source for the [Games I Know](https://gamesiknow.com/) WordPress plugin, published on WordPress.org as
[gamesiknow-embed](https://wordpress.org/plugins/gamesiknow-embed/).

It adds free browser games (Tic Tac Toe, Four in a Row, Bingo, I Know trivia and more) to WordPress
posts and pages with a Gutenberg block or a `[gamesiknow]` shortcode. The games load in a responsive
iframe from gamesiknow.com.

## Install

- From WordPress: Plugins → Add New → search "Games I Know".
- Or download the zip from the [plugin page](https://wordpress.org/plugins/gamesiknow-embed/).

## Usage

```
[gamesiknow game="tic-tac-toe"]
```

Or insert the "Games I Know Game" block from the block inserter. The shortcode builder in wp-admin
(Games I Know → Shortcode Builder) generates the code for you.

Embedding on a site that isn't WordPress? See the [embed docs](https://gamesiknow.com/embed/docs/).

## Develop

```
npm run check   # syntax-check JS and JSON
npm run build   # build dist/gamesiknow-embed.zip
```

## License

GPLv2 or later. See [LICENSE](LICENSE).
