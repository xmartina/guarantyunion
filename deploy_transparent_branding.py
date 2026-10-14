from PIL import Image, ImageDraw, ImageFont, ImageFilter
import os
import shutil

# 1. Load clean transparent emblem
emblem = Image.open('scratch_emblem_clean.png').convert('RGBA')

# Font configuration
font_path = r'C:\Windows\Fonts\segoeuib.ttf'
if not os.path.exists(font_path):
    font_path = r'C:\Windows\Fonts\arialbd.ttf'

def render_logo(mode='light_text'):
    """
    mode: 'light_text' (for dark/translucent navbars: white + lime text)
          'dark_text'  (for bright/white pages: deep emerald teal + lime text)
    """
    scale_factor = 3
    canvas_w = 1025
    canvas_h = 330
    w_hires = canvas_w * scale_factor
    h_hires = canvas_h * scale_factor

    logo_hires = Image.new('RGBA', (w_hires, h_hires), (0, 0, 0, 0))

    # Resize emblem to target height
    target_h = int(285 * scale_factor)
    emb_ratio = target_h / emblem.size[1]
    target_w = int(emblem.size[0] * emb_ratio)
    emblem_resized = emblem.resize((target_w, target_h), Image.Resampling.LANCZOS)

    # Position emblem
    emblem_x = int(25 * scale_factor)
    emblem_y = (h_hires - target_h) // 2
    logo_hires.alpha_composite(emblem_resized, (emblem_x, emblem_y))

    # Typography
    font_l1 = ImageFont.truetype(font_path, int(66 * scale_factor))
    font_l2 = ImageFont.truetype(font_path, int(46 * scale_factor))

    text_x = emblem_x + target_w + int(38 * scale_factor)
    text_l1 = "HERITAGE CROWN"
    text_l2 = "CREDIT UNION"

    l1_y = int(72 * scale_factor)
    l2_y = int(178 * scale_factor)

    def draw_tracked_text(draw, text, font, start_x, y, fill, tracking=0):
        cur_x = start_x
        for char in text:
            draw.text((cur_x, y), char, font=font, fill=fill)
            bbox = font.getbbox(char)
            w = (bbox[2] - bbox[0]) if bbox else font.size // 2
            cur_x += w + tracking

    if mode == 'light_text':
        # Drop shadow layer
        shadow_layer = Image.new('RGBA', (w_hires, h_hires), (0, 0, 0, 0))
        shadow_draw = ImageDraw.Draw(shadow_layer)
        shadow_color = (0, 15, 8, 210)
        draw_tracked_text(shadow_draw, text_l1, font_l1, text_x, l1_y + int(3 * scale_factor), shadow_color, tracking=int(5 * scale_factor))
        draw_tracked_text(shadow_draw, text_l2, font_l2, text_x, l2_y + int(3 * scale_factor), shadow_color, tracking=int(9 * scale_factor))
        shadow_layer = shadow_layer.filter(ImageFilter.GaussianBlur(radius=int(2.5 * scale_factor)))
        logo_hires.alpha_composite(shadow_layer)

        # Foreground
        fg_layer = Image.new('RGBA', (w_hires, h_hires), (0, 0, 0, 0))
        fg_draw = ImageDraw.Draw(fg_layer)
        draw_tracked_text(fg_draw, text_l1, font_l1, text_x, l1_y, (255, 255, 255, 255), tracking=int(5 * scale_factor))
        draw_tracked_text(fg_draw, text_l2, font_l2, text_x, l2_y, (203, 248, 57, 255), tracking=int(9 * scale_factor))
        logo_hires.alpha_composite(fg_layer)
    else:
        # Dark text version for white/light backgrounds
        fg_layer = Image.new('RGBA', (w_hires, h_hires), (0, 0, 0, 0))
        fg_draw = ImageDraw.Draw(fg_layer)
        # Deep emerald teal (#104042)
        draw_tracked_text(fg_draw, text_l1, font_l1, text_x, l1_y, (16, 64, 66, 255), tracking=int(5 * scale_factor))
        # Vibrant lime / forest green
        draw_tracked_text(fg_draw, text_l2, font_l2, text_x, l2_y, (35, 130, 20, 255), tracking=int(9 * scale_factor))
        logo_hires.alpha_composite(fg_layer)

    return logo_hires.resize((canvas_w, canvas_h), Image.Resampling.LANCZOS)

def render_favicon(size=256):
    favicon = Image.new('RGBA', (size, size), (0, 0, 0, 0))
    # Target height 90% of canvas with breathing room
    target_h = int(size * 0.90)
    ratio = target_h / emblem.size[1]
    target_w = int(emblem.size[0] * ratio)
    resized_emblem = emblem.resize((target_w, target_h), Image.Resampling.LANCZOS)

    pos_x = (size - target_w) // 2
    pos_y = (size - target_h) // 2
    favicon.alpha_composite(resized_emblem, (pos_x, pos_y))
    return favicon

# Generate Assets
primary_logo = render_logo(mode='light_text')
dark_logo = render_logo(mode='dark_text')
favicon_256 = render_favicon(256)
favicon_512 = render_favicon(512)

# Save master copies
primary_logo.save('assets/img/logo.png', format='PNG')
dark_logo.save('assets/img/logo-dark.png', format='PNG')
favicon_256.save('assets/img/favicon.png', format='PNG')

# Save multi-size favicon.ico
icon_sizes = [(16, 16), (32, 32), (48, 48), (64, 64), (128, 128), (256, 256)]
favicon_256.save('assets/img/favicon.ico', format='ICO', sizes=icon_sizes)

# Copy to all project reference paths
copy_targets = [
    'assets/settings/logo.png',
    'assets/images/logo/logo.png',
]

for t in copy_targets:
    target_dir = os.path.dirname(t)
    if os.path.exists(target_dir):
        shutil.copy2('assets/img/logo.png', t)
        print(f"Copied primary logo to: {t}")

print("All branding assets successfully created and deployed with full alpha transparency!")
