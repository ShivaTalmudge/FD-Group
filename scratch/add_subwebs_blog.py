import os
import re

base_dir = r"d:\FD_GROUP\FD_GROUP_TST"

# Define target subdirectories and their replacement rules
sub_brands = [
    {
        "name": "fifo-engineering",
        "dir": os.path.join(base_dir, "fifo-engineering"),
        "target": r'<li class=""><a href="contact\.html">\s*Contact Us</a>\s*</li>',
        "replacement": """<li class=""><a href="blog.html">
													Blog</a>

											</li>
											<li class=""><a href="contact.html">
													Contact Us</a>

											</li>"""
    },
    {
        "name": "3d-polymer",
        "dir": os.path.join(base_dir, "3d-polymer"),
        "target": r'<li><a href="contact\.html">Contact Us</a></li>',
        "replacement": """<li><a href="blog.html">Blog</a></li>
                                        <li><a href="contact.html">Contact Us</a></li>"""
    },
    {
        "name": "fifo-industries",
        "dir": os.path.join(base_dir, "fifo-industries"),
        "target": r'<li>\s*<a class="nav-link" href="contact\.html">\s*<span>Contact Us</span>\s*</a>\s*</li>',
        "replacement": """<li>
												<a class="nav-link" href="blog.html">
													<span>Blog</span>
												</a>
											</li>
											<li>
												<a class="nav-link" href="contact.html">
													<span>Contact Us</span>
												</a>
											</li>"""
    }
]

def process_files():
    for brand in sub_brands:
        print(f"Processing brand: {brand['name']}...")
        if not os.path.exists(brand["dir"]):
            print(f"Directory {brand['dir']} does not exist. Skipping.")
            continue
            
        file_count = 0
        mod_count = 0
        
        for filename in os.listdir(brand["dir"]):
            if filename.endswith(".html"):
                file_count += 1
                file_path = os.path.join(brand["dir"], filename)
                
                with open(file_path, "r", encoding="utf-8", errors="ignore") as f:
                    content = f.read()
                
                # Check if the file already has blog.html link
                if 'href="blog.html"' in content or 'href="./blog.html"' in content:
                    print(f"  {filename}: Already has blog.html link")
                    continue
                
                # Use regex with ignorecase and dotall to find the active header link
                match = re.search(brand["target"], content, re.IGNORECASE | re.DOTALL)
                if match:
                    # Replace the match with the new content
                    new_content = re.sub(brand["target"], brand["replacement"], content, flags=re.IGNORECASE | re.DOTALL)
                    with open(file_path, "w", encoding="utf-8") as f:
                        f.write(new_content)
                    mod_count += 1
                else:
                    print(f"  {filename}: Warning - Target menu item not found!")
                        
        print(f"Completed {brand['name']}: processed {file_count} files, modified {mod_count} files.")

if __name__ == "__main__":
    process_files()
