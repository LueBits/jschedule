import os, glob

ROOT = r'D:\source\jschedule/src'

def make_header(subpackage):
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

def process(path, subpackage):
    with open(path, 'r', encoding='utf-8') as f:
        lines = f.read().split('\n')
    # find index of first line that starts with declare(strict_types=1);
    idx = None
    for i, ln in enumerate(lines):
        if ln.startswith('declare(strict_types=1);'):
            idx = i
            break
    if idx is None:
        print('no declare in', path)
        return
    # ensure there's a blank line before declare (there usually is)
    # insert header block before declare, preceded by a blank line already existing
    header_lines = make_header(subpackage)
    new_lines = lines[:idx] + header_lines + [''] + lines[idx:]
    with open(path, 'w', encoding='utf-8') as f:
        f.write('\n'.join(new_lines))
    print('updated', os.path.basename(path))

for sub, dirname in [('com_jschedule', 'com_jschedule'), (None, 'lib_untisimport')]:
    root = os.path.join(ROOT, dirname)
    for fp in glob.glob(os.path.join(root, '**', '*.php'), recursive=True):
        process(fp, sub)
