<?php
  /** @var Foil\Template\Template $t */
  /** @var \IXP\Models\Customer $c */
  $c = $t->cust;
?>

<?php if( $c->typeAssociate() ): ?>
    <span class="badge badge-warning tw:p-1"><?= __( 'ASSOCIATE MEMBER' ) ?></span>
<?php elseif( $c->typeProBono() ): ?>
    <span class="badge badge-info"><?= __( 'PROBONO MEMBER' ) ?></span>
<?php elseif( $c->typeInternal() ): ?>
    <span class="badge  badge-primary"><?= __( 'INTERNAL INFRASTRUCTURE' ) ?></span>
<?php elseif( $c->typeFull() ): ?>
    <span class="badge  badge-success"><?= __( 'FULL MEMBER' ) ?></span>
<?php else: ?>
    <span class="badge"><?= __( 'UNKNOWN MEMBER TYPE' ) ?></span>
<?php endif; ?>

<?php if( $c->hasLeft() ): ?>
    <span class="badge  badge-danger"><?= __( 'ACCOUNT CLOSED' ) ?></span>
<?php endif; ?>
<?php if( $t->resellerMode() ): ?>
    <?php if( $c->isReseller ): ?>
        <span class="badge  badge-secondary">RESELLER</span>
    <?php elseif( $c->reseller ): ?>
        <span class="badge  badge-secondary">RESOLD CUSTOMER</span>
    <?php endif; ?>
<?php endif; ?>

<?php if( !$c->typeAssociate()  &&  !$c->statusNormal() ): ?>
    <?php if( $c->statusNotConnected() ): ?>
        <span class="badge  badge-warning">NOT CONNECTED</span>
    <?php elseif( $c->statusSuspended() ): ?>
        <span class="badge  badge-danger">SUSPENDED</span>
    <?php else: ?>
        <span class="badge  badge-primary">UNKNOWN CUSTOMER STATUS</span>
    <?php endif; ?>
<?php endif; ?>