# Secure Patterns for Joomla 5/6

Adapt names to the extension and verify signatures against the target version.

## State-changing controller task
Token, then permission on the concrete record, then the action.

```php
public function approve(): void
{
    $this->checkToken();

    $id   = $this->input->post->getInt('id');
    $user = $this->app->getIdentity();

    if ($id <= 0 || !$user->authorise('core.edit.state', 'com_example.item.' . $id)) {
        throw new NotAllowed(Text::_('JERROR_ALERTNOAUTHOR'), 403);
    }

    $this->getModel('Item')->approve($id);
}
```
`NotAllowed` is `Joomla\CMS\Access\Exception\NotAllowed`.

## AJAX plugin handler
Return values depend on the plugin's event style; the checks do not.

```php
if (!Session::checkToken('post')) {
    throw new NotAllowed(Text::_('JINVALID_TOKEN'), 403);
}

$user = $this->getApplication()->getIdentity();

if ($user->guest || !$user->authorise('core.manage', 'com_example')) {
    throw new NotAllowed(Text::_('JERROR_ALERTNOAUTHOR'), 403);
}
```

## Query with bound values

```php
$query = $db->getQuery(true)
    ->select($db->quoteName(['id', 'title']))
    ->from($db->quoteName('#__example_items'))
    ->where($db->quoteName('created_by') . ' = :owner')
    ->bind(':owner', $userId, ParameterType::INTEGER);
```

## Output

```php
<a href="<?php echo Route::_('index.php?option=com_example&view=item&id=' . (int) $item->id); ?>">
    <?php echo $this->escape($item->title); ?>
</a>
```

## Upload
1. Token and permission check.
2. Check the upload error code and size.
3. Allow only listed extensions and verify the content type on the server.
4. Generate the file name; never take the target directory from the request.
5. Store outside the web root if the file is private, and serve it through an ACL-checked task.
