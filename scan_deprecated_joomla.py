import os
import re
from pathlib import Path

root = Path('src/com_jschedule')
joomla = Path('src/Joomla')
import_re = re.compile(r'^use\s+([^;]+);', re.MULTILINE)
call_re = re.compile(r'\b([A-Za-z0-9_]+)::([A-Za-z0-9_]+)')

imports = set()
uses = set()
for path in root.rglob('*.php'):
    text = path.read_text(encoding='utf-8', errors='ignore')
    for m in import_re.finditer(text):
        imports.add(m.group(1).strip())
    for m in call_re.finditer(text):
        uses.add((m.group(1), m.group(2)))

joomla_imports = sorted(i for i in imports if i.startswith('Joomla\\'))
print('Joomla imports in com_jschedule:')
for imp in joomla_imports:
    print(imp)

candidates = sorted(set(cls for cls, _ in uses if cls in {
    'Factory','Route','Text','HTMLHelper','LayoutHelper','ToolbarHelper','ComponentHelper',
    'Table','Input','Session','InstallerAdapter','CMSApplicationInterface','MVCComponent',
    'MVCFactoryServiceInterface','MVCFactoryServiceTrait','BaseDatabaseModel','AdminModel',
    'ListModel','BaseController','FormController','ModelInterface','ComponentHelper','DatabaseInterface',
    'QueryInterface','ParameterType','User','Folder','File','Registry'
}))
print('\nCandidate Joomla classes from com_jschedule uses:')
for c in candidates:
    print(c)

methods = sorted(set(method for cls, method in uses if cls in candidates))
print('\nCandidate Joomla method names used in com_jschedule:')
for m in methods:
    print(m)

# Search Joomla tree for deprecated mentions of candidate classes or methods
print('\nDeprecated matches in Joomla source:')
for path in joomla.rglob('*.php'):
    text = path.read_text(encoding='utf-8', errors='ignore')
    if '@deprecated' not in text:
        continue
    path_rel = path.relative_to(joomla)
    for cls in candidates:
        if re.search(r'\b' + re.escape(cls) + r'\b', text):
            print(f'{path_rel}: class {cls} referenced in deprecated block')
            break
    for method in methods:
        if re.search(r'\b' + re.escape(method) + r'\b', text):
            print(f'{path_rel}: method {method} referenced in deprecated block')
            break
