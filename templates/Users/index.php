<?php
$currentUser = $this->request
    ->getAttribute('identity')
    ?->getOriginalData();

$isAdmin = $currentUser?->role === 'Admin';
?>

<div class="users index content">
    <?php echo $this->Html->link(__('New User'), ['action' => 'add'], ['class' => 'button float-right']); ?>
    <h3><?php

    echo __($currentUser->role); ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?php echo $this->Paginator->sort('id'); ?></th>
                    <th><?php echo $this->Paginator->sort('email'); ?></th>
                    <th><?php echo $this->Paginator->sort('created'); ?></th>
                    <th><?php echo $this->Paginator->sort('modified'); ?></th>
                    <th class="actions"><?php echo __('Actions'); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user) { ?>
                <tr>
                    <td><?php echo $this->Number->format($user->id); ?></td>
                    <td><?php echo h($user->email); ?></td>
                    <td><?php echo h($user->created); ?></td>
                    <td><?php echo h($user->modified); ?></td>
                    <td class="actions">
                        <?php echo $this->Html->link(__('View'), ['action' => 'view', $user->id]); ?>
                        <?php echo $this->Html->link(__('Edit'), ['action' => 'edit', $user->id]); ?>
                        <?php echo $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $user->id],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $user->id),
                            ]
                        ); ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?php echo $this->Paginator->first('<< '.__('first')); ?>
            <?php echo $this->Paginator->prev('< '.__('previous')); ?>
            <?php echo $this->Paginator->numbers(); ?>
            <?php echo $this->Paginator->next(__('next').' >'); ?>
            <?php echo $this->Paginator->last(__('last').' >>'); ?>
        </ul>
        <p><?php echo $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')); ?></p>
    </div>

    <?php echo $this->Form->postLink(
        'Logout',
        ['controller' => 'Users', 'action' => 'logout'],
        ['confirm' => 'Are you sure you want to logout?']
    ); ?>
</div>