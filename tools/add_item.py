#!/usr/bin/env python3
"""Add one post to the AVPR feed.

Usage:  python3 tools/add_item.py item.json [item2.json ...]

item.json fields:
  title, excerpt, rutitr, categories (list of WordPress category IDs),
  slider (bool), focus_keyword (optional),
          OWNER RULE: an item about Mahan Air (category 56 or Mahan in the title) may be
          published, but must NEVER be the slider item; the script forces slider off for it,
          so choose a different item for the slider.
  author:      optional; OWNER RULE: every item carries one of AUTHORS, alternating item by
               item (the script picks the name not used by the newest item in the feed).
               Shown as a byline at the end of the text and sent as "author" in feed.json
               (the WordPress plugin can map it to the post author). A block that is just
               "<em>تحریریه AVPR</em>" is replaced by the byline.
  short_title: REQUIRED headline of at most 8 words, shown in the homepage slider
               (written by hand, never a cut-off title; no ellipsis),
  blocks: list of strings. A string starting with "<h2", "<ul" or "<ol" is used
          as-is; anything else becomes a paragraph.
  image_query: Wikimedia Commons search text (English works best)
  image_pick:  optional substring the chosen file title must contain
  image_alt:   Persian alt text
  image_file:  optional exact Commons file title ("File:....jpg") instead of a search
  gallery:     optional photo story / slideshow (category عکاسی هوانوردی=261). List of entries:
               {"file": "File:....jpg", "caption": "..."}            exact Commons photo (free licence)
               {"query": "Iran Air Boeing 747", "pick": "EP-", "caption": "..."}   Commons search
               {"planespotters_reg": "EP-IFA", "caption": "..."}     newest Planespotters photo of that
                   registration via their public API; shown hotlinked with photographer + link back
                   (their terms; never download or re-host Planespotters photos)
               Commons photos are downloaded into images/ and credited per slide. If the item has
               no image_* fields, the first Commons gallery photo also becomes the featured photo.
  gallery_title: optional heading shown above the slideshow
  video:       optional embedded video (category ویدیو=262 is added automatically; never slider): {"src": Aparat "/v/<hash>"
               or YouTube URL or direct .mp4, "title": ..., "credit": maker/channel,
               "source": site or organisation name, "source_url": page of the original}.
               Only official embeds (Aparat/YouTube players) or files the owner may publish.
  media_after: optional index of the block after which the gallery/video is placed (default 1)

The script finds a free, landscape, >=1600px photo on Wikimedia Commons, downloads
the 1920px version into images/, adds the photo credit to the post, and puts the
item at the top of feed.json. The WordPress plugin on avpr.ir publishes it.
"""
import hashlib, json, os, re, sys, time, urllib.parse, urllib.request
from datetime import datetime, timezone

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
FEED = os.path.join(ROOT, 'feed.json')
UA = 'AVPR-Feed-Bot/1.0 (https://avpr.ir; https://github.com/femani67/avpr-feed)'
API = 'https://commons.wikimedia.org/w/api.php'
MAX_ITEMS = 400
AUTHORS = ['محمدعلی فخارمنش', 'فاطمه ایمانی']
BAD = re.compile(r'air ?base|air force|navy|naval|military|army|usaf|raf |marine|warship|missile|fighter|bomber|cvn|uss |sailor', re.I)


def get(url, binary=False, tries=6):
    for i in range(tries):
        try:
            req = urllib.request.Request(url, headers={'User-Agent': UA})
            with urllib.request.urlopen(req, timeout=60) as r:
                data = r.read()
                return data if binary else json.loads(data)
        except urllib.error.HTTPError as e:
            if e.code in (429, 503) and i < tries - 1:
                time.sleep(20 * (i + 1)); continue
            raise
        except Exception:
            if i < tries - 1:
                time.sleep(3); continue
            raise


def used_images():
    if not os.path.exists(FEED):
        return set()
    with open(FEED, encoding='utf-8') as f:
        return {i.get('image', {}).get('source') for i in json.load(f).get('items', [])}


def find_image(query=None, pick=None, exact=None):
    params = {'action': 'query', 'prop': 'imageinfo', 'format': 'json',
              'iiprop': 'url|size|extmetadata|mime', 'iiurlwidth': '1920'}
    if exact:
        params['titles'] = exact
    else:
        params.update({'generator': 'search', 'gsrsearch': query + ' filetype:bitmap',
                       'gsrnamespace': '6', 'gsrlimit': '25'})
    data = get(API + '?' + urllib.parse.urlencode(params))
    pages = sorted((data.get('query') or {}).get('pages', {}).values(), key=lambda p: p.get('index', 0))
    seen = used_images()
    for p in pages:
        if 'imageinfo' not in p:
            continue
        i = p['imageinfo'][0]; m = i.get('extmetadata', {})
        lic = (m.get('LicenseShortName') or {}).get('value', '')
        if not exact:
            if i['width'] < 1600 or i['width'] <= i['height'] * 1.2: continue
            if 'jpeg' not in i['mime'] and 'png' not in i['mime']: continue
            if not lic or re.search('fair|non-free', lic, re.I): continue
            if pick and pick.lower() not in p['title'].lower(): continue
            if i['descriptionurl'] in seen: continue
            if BAD.search(p['title']): continue
        artist = re.sub('<[^>]+>', '', (m.get('Artist') or {}).get('value', '')).strip()[:60] or 'ناشناس'
        return {'title': p['title'], 'thumb': i.get('thumburl') or i['url'], 'page': i['descriptionurl'],
                'license': lic or 'free', 'artist': artist}
    return None


RAW = 'https://raw.githubusercontent.com/femani67/avpr-feed/main/'


def clean(t):
    return re.sub(r'\s+', ' ', str(t or '').replace('|', '/').replace(']', ')').replace('[', '(')).strip()


def find_gallery_photo(e):
    params = {'action': 'query', 'prop': 'imageinfo', 'format': 'json',
              'iiprop': 'url|size|extmetadata|mime', 'iiurlwidth': '1280'}  # Wikimedia only serves standard thumbnail widths
    if e.get('file'):
        params['titles'] = e['file']
    else:
        params.update({'generator': 'search', 'gsrsearch': e['query'] + ' filetype:bitmap',
                       'gsrnamespace': '6', 'gsrlimit': '30'})
    for _ in range(4):
        data = get(API + '?' + urllib.parse.urlencode(params))
        if 'busy' not in str((data.get('error') or {}).get('code', '')):
            break
        time.sleep(20)
    pages = sorted((data.get('query') or {}).get('pages', {}).values(), key=lambda p: p.get('index', 0))
    for p in pages:
        if 'imageinfo' not in p:
            continue
        i = p['imageinfo'][0]; m = i.get('extmetadata', {})
        lic = (m.get('LicenseShortName') or {}).get('value', '')
        if not lic or re.search('fair|non-free', lic, re.I): continue
        if not e.get('file'):
            if i['width'] < 1200 or i['width'] < i['height']: continue
            if 'jpeg' not in i['mime'] and 'png' not in i['mime']: continue
            if e.get('pick') and e['pick'].lower() not in p['title'].lower(): continue
            if BAD.search(p['title']): continue
        artist = re.sub('<[^>]+>', '', (m.get('Artist') or {}).get('value', '')).strip()[:60] or 'ناشناس'
        thumb = i.get('thumburl') or i['url']
        if i['width'] < 1280:  # originals are rate-limited by Wikimedia: ask for a standard 960px thumbnail
            mm = re.match(r'(https://upload\.wikimedia\.org/wikipedia/commons/)(\w/\w\w/)([^?]+)', i['url'])
            if mm:
                thumb = mm.group(1) + 'thumb/' + mm.group(2) + mm.group(3) + '/960px-' + mm.group(3)
        return {'title': p['title'], 'thumb': thumb, 'page': i['descriptionurl'],
                'license': lic, 'artist': artist}
    return None


def build_gallery(spec, item_id, now):
    rows, first = [], None
    for n, e in enumerate(spec.get('gallery') or [], 1):
        if e.get('planespotters_reg'):
            reg = e['planespotters_reg'].strip().upper()
            try:
                d = get('https://api.planespotters.net/pub/photos/reg/' + urllib.parse.quote(reg))
                ph = (d.get('photos') or [None])[0]
            except Exception as ex:
                print(f'  planespotters {reg}: {ex}'); ph = None
            if not ph:
                print(f'  planespotters {reg}: no photo, skipped'); continue
            rows.append('|'.join([ph['thumbnail_large']['src'], clean(e.get('caption') or reg), clean(ph.get('photographer')),
                                  'Planespotters.net', ph['link']]))
            continue
        img = find_gallery_photo(e)
        if not img:
            print(f'  gallery entry {n}: no free photo found, skipped ({e})'); continue
        rel = f'images/{now:%Y}/{now:%m}/{item_id}-g{n}.jpg'
        os.makedirs(os.path.join(ROOT, os.path.dirname(rel)), exist_ok=True)
        with open(os.path.join(ROOT, rel), 'wb') as f:
            f.write(get(img['thumb'], binary=True))
        time.sleep(3)  # be gentle with Wikimedia
        rows.append('|'.join([RAW + rel, clean(e.get('caption') or ''), clean(img['artist']),
                              'Wikimedia Commons · ' + clean(img['license']), img['page']]))
        if not first:
            first = dict(img, rel=rel)
    if not rows:
        return None, None
    sc = '[avpr_gallery title="' + clean(spec.get('gallery_title', '')).replace('"', "'") + '"]\n' + '\n'.join(rows) + '\n[/avpr_gallery]'
    return '<!-- wp:shortcode -->\n' + sc + '\n<!-- /wp:shortcode -->', first


def build_video(v):
    if not v or not v.get('src'):
        return None
    a = ' '.join(f'{k}="' + clean(v.get(k, '')).replace('"', "'") + '"' for k in ('src', 'title', 'credit', 'source', 'source_url'))
    return '<!-- wp:shortcode -->\n[avpr_video ' + a + ']\n<!-- /wp:shortcode -->'


def next_author(spec):
    """Owner rule: alternate the two author names item by item."""
    if spec.get('author') in AUTHORS:
        return spec['author']
    last = None
    if os.path.exists(FEED):
        with open(FEED, encoding='utf-8') as f:
            last = next((i.get('author') for i in json.load(f).get('items', []) if i.get('author')), None)
    if last in AUTHORS:
        return AUTHORS[(AUTHORS.index(last) + 1) % len(AUTHORS)]
    return AUTHORS[0]


def block(t):
    t = t.strip()
    if t.startswith('<h2') or t.startswith('<h3'):
        return '<!-- wp:heading -->\n' + t + '\n<!-- /wp:heading -->'
    if t.startswith('<ul') or t.startswith('<ol'):
        tag = 'ol' if t.startswith('<ol') else 'ul'
        attr = ' {"ordered":true}' if tag == 'ol' else ''
        return '<!-- wp:list' + attr + ' -->\n' + t + '\n<!-- /wp:list -->'
    return '<!-- wp:paragraph -->\n<p>' + t + '</p>\n<!-- /wp:paragraph -->'


def add(path):
    with open(path, encoding='utf-8') as f:
        spec = json.load(f)
    for k in ('title', 'short_title', 'excerpt', 'blocks', 'categories'):
        if not spec.get(k):
            sys.exit(f'{path}: missing {k}')
    img = None
    if spec.get('image_file'):
        img = find_image(exact=spec['image_file'])
    if len(spec['short_title'].split()) > 8:
        sys.exit(f'{path}: short_title has more than 8 words')
    if not img and spec.get('image_query'):
        img = find_image(spec['image_query'], spec.get('image_pick'))
        if not img and spec.get('image_pick'):
            img = find_image(spec['image_query'])
    for q in spec.get('image_fallbacks', []):
        if img: break
        img = find_image(q)
    now = datetime.now(timezone.utc)
    item_id = now.strftime('%Y%m%d%H%M%S') + '-' + hashlib.sha1(spec['title'].encode()).hexdigest()[:8]
    gal_block, gal_first = build_gallery(spec, item_id, now) if spec.get('gallery') else (None, None)
    if spec.get('gallery') and not gal_block:
        sys.exit(f'{path}: gallery has no usable photo')
    if not img and gal_first:
        img = gal_first
    if not img:
        sys.exit(f'{path}: no suitable photo found — try another image_query')
    rel = f'images/{now:%Y}/{now:%m}/{item_id}.jpg'
    os.makedirs(os.path.join(ROOT, os.path.dirname(rel)), exist_ok=True)
    if img.get('rel'):
        with open(os.path.join(ROOT, img['rel']), 'rb') as a, open(os.path.join(ROOT, rel), 'wb') as b:
            b.write(a.read())
    else:
        with open(os.path.join(ROOT, rel), 'wb') as f:
            f.write(get(img['thumb'], binary=True))

    credit = f"عکس: {img['artist']} / Wikimedia Commons ({img['license']})"
    author = next_author(spec)
    byline = '<!-- wp:paragraph -->\n<p class="avpr-author"><em>نویسنده: ' + author + '</em></p>\n<!-- /wp:paragraph -->'
    blocks = [b for b in spec['blocks'] if not re.fullmatch(r'\s*<em>\s*تحریریه AVPR\s*</em>\s*', b)]
    if spec.get('video') and 262 not in spec['categories']:
        spec['categories'] = [262] + [c for c in spec['categories'] if c != 107]  # ویدیو (child of رسانه); kept out of the slider
    if spec.get('video'):
        spec['slider'] = False
    parts = [block(b) for b in blocks]
    media = [m for m in (gal_block, build_video(spec.get('video'))) if m]
    at = min(int(spec.get('media_after', 1)), len(parts))
    parts[at:at] = media
    content = '\n\n'.join(parts) + '\n\n' + byline
    content += ('\n\n<!-- wp:paragraph -->\n<p class="avpr-credit"><small><a href="' + img['page'] +
                '" target="_blank" rel="noopener">' + credit + '</a></small></p>\n<!-- /wp:paragraph -->')

    # Owner's rule: Mahan items may be published on the site but never on the homepage slider.
    slider = bool(spec.get('slider'))
    if slider and (56 in spec['categories'] or re.search('ماهان|mahan', spec['title'] + ' ' + spec.get('short_title', ''), re.I)):
        print(f'NOTE: slider turned off for a Mahan item (owner rule): {spec["title"]} — pick another item for the slider')
        slider = False

    item = {'id': item_id, 'created': now.isoformat(), 'title': spec['title'], 'excerpt': spec['excerpt'],
            'author': author,
            'rutitr': spec.get('rutitr', ''), 'short_title': spec['short_title'].strip(), 'slider': slider,
            'categories': spec['categories'], 'focus_keyword': spec.get('focus_keyword', ''),
            'content': content,
            'image': {'path': rel, 'alt': spec.get('image_alt', spec['title']), 'caption': credit,
                      'source': img['page']}}
    feed = {'items': []}
    if os.path.exists(FEED):
        with open(FEED, encoding='utf-8') as f:
            feed = json.load(f)
    if any(i['title'].strip() == spec['title'].strip() for i in feed['items']):
        print(f'SKIP (duplicate title): {spec["title"]}'); return
    feed['items'].insert(0, item)
    feed['items'] = feed['items'][:MAX_ITEMS]
    feed['updated'] = now.isoformat()
    with open(FEED, 'w', encoding='utf-8') as f:
        json.dump(feed, f, ensure_ascii=False, indent=1)
    print(f'OK {item_id} | {img["title"]} | {spec["title"]}')


if __name__ == '__main__':
    for p in sys.argv[1:]:
        add(p)
