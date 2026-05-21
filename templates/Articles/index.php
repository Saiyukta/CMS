<?php
$user = $this->request
    ->getAttribute('identity')
    ?->getOriginalData();
?>

<h1>Articles</h1>

<h3>
    Role: <?php echo h($user?->role ?? 'Guest'); ?>
</h3>


<?php echo $this->Html->link(
    'Add Article',
    ['action' => 'add']
); ?>


<table>

  <tr>
    <th>Title</th>
    <th>Created</th>

    <?php
    if (
        in_array($user?->role, ['Admin', 'Publisher', 'Editor'])
    ) {
        echo '<th>Action</th>';
    }
?>
   
  </tr>

  <?php foreach ($articles as $article) { ?>

    <tr>

      <td>
        <?php echo $this->Html->link(
            $article->title,
            ['action' => 'view', $article->slug]
        ); ?>
      </td>

      <td>
        <?php echo $article->created->format(DATE_RFC850); ?>
      </td>

      <td>

        <?php
        if (
            in_array($user?->role, ['Admin', 'Publisher', 'Editor'])
        ) {
            echo $this->Html->link(
                'Edit',
                ['action' => 'edit', $article->slug]
            );
        }
      ?>
        

        <?php
      if (
          in_array($user?->role, ['Admin', 'Publisher'])
      ) {
          echo $this->Form->deleteLink(
              ' | Delete',
              ['action' => 'delete', $article->slug],
              ['confirm' => 'Are you sure?']
          );
      }
      ?>

      </td>

    </tr>

  <?php } ?>

</table>

<div class="paginator">

    <ul class="pagination">

        <?php echo $this->Paginator->first('<< First'); ?>

        <?php echo $this->Paginator->prev('< Previous'); ?>

        <?php echo $this->Paginator->numbers(); ?>

        <?php echo $this->Paginator->next('Next >'); ?>

        <?php echo $this->Paginator->last('Last >>'); ?>

    </ul>

    <p>
        <?php
        echo $this->Paginator->counter(
            'Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total'
        );
?>
    </p>

</div>