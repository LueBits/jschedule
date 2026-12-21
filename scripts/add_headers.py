#!/usr/bin/env python3
"""Add Joomla-style PHP header to all source files under src/com_jschedule and src/lib_untisimport."""

import os
import glob

ROOT = r"D:\source\jschedule\src"

HEADERS = {
    "com_jschedule": "/**\n * @package     JSchedule\n * @subpackage  com_jschedule\n *\n * @copyright   Copyright (C) 2026 LueBit Labs\n * @license     GNU General Public License version 2 or later; see LICENSE\n */\n",
    "lib_untisimport": "/**\n * @package     JSchedule\n * @subpackage  untisimport\n *\n * @copyright   Copyright (C) 2026 LueBit Labs\n * @license     GNU General Public License version 2 or later; see LICENSE\n */\n",
}

def add_header(filepath, subpackage):
    with open(filepath, "r", encoding="utf-8") as f:
        content = f.read()

    if "@package     JSchedule" in content:
        return  # Already has header

    header = HEADERS[subpackage]

    # Insert header right after the first line if it starts with <?php
    if content.startswith("<?php"):
        rest = content[len("<?php"):]
        new_content = "<?php\n\n" + header + "\n" + rest
    else:
        new_content = "<?php\n\n" + header + "\n" + content

    with open(filepath, "w", encoding="utf-8") as f:
        f.write(new_content)

def main():
    for subpackage, dirname in [("com_jschedule", "com_jschedule"), ("lib_untisimport", "lib_untisimport")]:
        dirpath = os.path.join(ROOT, dirname)
        files = glob.glob(os.path.join(dirpath, "**", "*.php"), recursive=True)
        print(f"Processing {dirname}: {len(files)} files")
        for fp in files:
            add_header(fp, subpackage)

    print("All done.")

if __name__ == "__main__":
    main()
