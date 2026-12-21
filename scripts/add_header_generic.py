import os, glob

ROOT = r'D:\source\jschedule/src'

def header_lines(subpackage):
    lines = [
        '/**',
        ' * @package     JSchedule',
    ]
    if subpackage:
        lines.append(' * @subpackage  ' + subpackage)
    lines += [
        ' *',
        ' * @copyright   Copyright (C) 2026 LueBit Labs',
        ' * @license     GNU General Public License version 2 or later; see LICENSE',
        ' */',
    ]
    return lines

def add_header(path, subpackage):
    with open(path, 'r', encoding='utf-8') as f:
        content = f.read()
    if '@package     JSchedule' in content:
        return False
    # Only handle files that start with <?php
    if not content.startswith('<?php'):
        print('SKIP (no <?php):', os.path.basename(path))
        return False
    sub = content.split('\n')
    # find first line equal to <?php
    idx = None
    for i, ln in enumerate(sub):
        if ln.strip() == '<?php':
            idx = i
            break
    if idx is None:
        print('SKIP (no <?php line):', os.path.basename(path))
        return False
    h = header_lines(subpackage)
    # insert: keep lines up to idx, then '' (blank), then h, then '' (blank), then rest
    new_sub = sub[:idx+1] + [''] + h + [''] + sub[idx+1:]
    with open(path, 'w', encoding='utf-8') as f:
        f.write('\n'.join(new_sub))
    return True

for sub, dirname in [('com_jschedule', 'com_jschedule'), (None, 'lib_untisimport')]:
    root = os.path.join(ROOT, dirname)
    for fp in glob.glob(os.path.join(root, '**', '*.php'), recursive=True):
        if add_header(fp, sub):
            print('added header:', os.path.basename(fp))

print("done")
