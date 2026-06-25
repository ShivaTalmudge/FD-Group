import re

file_path = 'd:/FD_GROUP/FD_GROUP_TST/blog-post-template.php'
with open(file_path, 'r', encoding='utf-8') as f:
    content = f.read()

# Replace img, css, js paths
content = re.sub(r'([\"\'\s])\.\./img/', r'\1/img/', content)
content = re.sub(r'([\"\'\s])img/', r'\1/img/', content)
content = re.sub(r'([\"\'\s])\.\./css/', r'\1/css/', content)
content = re.sub(r'([\"\'\s])css/', r'\1/css/', content)
content = re.sub(r'([\"\'\s])\.\./js/', r'\1/js/', content)
content = re.sub(r'([\"\'\s])js/', r'\1/js/', content)

# Remove double slashes that might have been created by accident (like //img/)
content = content.replace('\"//img/', '\"/img/')
content = content.replace('\"//css/', '\"/css/')
content = content.replace('\"//js/', '\"/js/')

# Replace html page links
content = re.sub(r'href=([\"\'])index\.html', r'href=\1/index.html', content)
content = re.sub(r'href=([\"\'])about\.html', r'href=\1/about.html', content)
content = re.sub(r'href=([\"\'])management-team\.html', r'href=\1/management-team.html', content)
content = re.sub(r'href=([\"\'])our-market\.html', r'href=\1/our-market.html', content)
content = re.sub(r'href=([\"\'])blog\.html', r'href=\1/blog.html', content)
content = re.sub(r'href=([\"\'])contact\.html', r'href=\1/contact.html', content)
content = re.sub(r'href=([\"\'])blog\.php', r'href=\1/blog.php', content)
content = re.sub(r'href=([\"\'])index\.php', r'href=\1/index.php', content)

# Replace directory links
content = re.sub(r'href=([\"\'])\.\/?fifo-engineering', r'href=\1/fifo-engineering', content)
content = re.sub(r'href=([\"\'])\.\/?3d-polymer', r'href=\1/3d-polymer', content)
content = re.sub(r'href=([\"\'])\.\/?fifo-industries', r'href=\1/fifo-industries', content)

with open(file_path, 'w', encoding='utf-8') as f:
    f.write(content)

print('Updated blog-post-template.php successfully.')
