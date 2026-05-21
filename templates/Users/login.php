
<div class="users form content">
   
<?php echo $this->Flash->render(); ?>
    
<h3>Login</h3>
    
<?php echo $this->Form->create(); ?>
    
<fieldset>
        
<legend>
  <?php echo __('Please enter your email and password'); ?>
</legend>
        
<?php echo $this->Form->control('email', ['required' => true]); ?>
        
<?php echo $this->Form->control('password', ['required' => true]); ?>
   
</fieldset>
    
<?php echo $this->Form->button(__('Login')); ?>
   
<?php echo $this->Form->end(); ?>

    
<?php echo $this->Html->link('Add User', ['action' => 'add']); ?>

</div>