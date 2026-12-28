import urllib.request
import os
import re

# Headers to pretend we are a modern browser so we get the woff2 files
HEADERS = {
    'User-Agent': 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/113.0.0.0 Safari/537.36'
}

def download_css_and_fonts(css_url, target_css_name):
    # Ensure fonts directory exists
    os.makedirs('public/fonts', exist_ok=True)
    os.makedirs('public/css', exist_ok=True)
    
    req = urllib.request.Request(css_url, headers=HEADERS)
    try:
        response = urllib.request.urlopen(req)
        css_content = response.read().decode('utf-8')
    except Exception as e:
        print(f"Error downloading {css_url}: {e}")
        return

    # Find all urls in css
    font_urls = re.findall(r'url\((.*?)\)', css_content)
    
    for url in font_urls:
        url = url.strip("'\"")
        file_name = url.split('/')[-1]
        
        # Download the font file
        print(f"Downloading {file_name} from {url}...")
        try:
            with urllib.request.urlopen(url) as font_response, open(f'public/fonts/{file_name}', 'wb') as out_file:
                out_file.write(font_response.read())
            
            # Replace url in css
            css_content = css_content.replace(url, f'../fonts/{file_name}')
        except Exception as e:
            print(f"Failed to download {url}: {e}")
            
    # Save the modified css
    with open(f'public/css/{target_css_name}', 'w') as f:
        f.write(css_content)
    print(f"Saved {target_css_name}")

if __name__ == '__main__':
    os.makedirs('public/vendor', exist_ok=True)
    
    # Download Fonts
    download_css_and_fonts('https://fonts.googleapis.com/css2?family=Fraunces:wght@400;600;700;800&family=Inter:wght@300;400;500;600;700&family=Space+Grotesk:wght@400;500;600;700&display=swap', 'fonts.css')
    download_css_and_fonts('https://fonts.bunny.net/css?family=instrument-sans:400,500,600', 'bunny-fonts.css')
    
    # Download JS and CSS libs
    assets = [
        ('https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js', 'public/vendor/alpine.min.js'),
        ('https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css', 'public/vendor/cropper.min.css'),
        ('https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js', 'public/vendor/cropper.min.js')
    ]
    
    import urllib.request
    for url, path in assets:
        print(f"Downloading {url} to {path}...")
        urllib.request.urlretrieve(url, path)
    
    print("Done downloading all assets.")
