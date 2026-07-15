<div class="card">
    <div class="card-header">
        <div>
            <h3 class="card-title">
                <?php echo e(__('Quotations')); ?>

            </h3>
        </div>

        <div class="card-actions">
            <?php if (isset($component)) { $__componentOriginalba2e1302df9546d76bee34e04e318642 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalba2e1302df9546d76bee34e04e318642 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.action.create','data' => ['route' => ''.e(route('quotations.create')).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('action.create'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['route' => ''.e(route('quotations.create')).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalba2e1302df9546d76bee34e04e318642)): ?>
<?php $attributes = $__attributesOriginalba2e1302df9546d76bee34e04e318642; ?>
<?php unset($__attributesOriginalba2e1302df9546d76bee34e04e318642); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalba2e1302df9546d76bee34e04e318642)): ?>
<?php $component = $__componentOriginalba2e1302df9546d76bee34e04e318642; ?>
<?php unset($__componentOriginalba2e1302df9546d76bee34e04e318642); ?>
<?php endif; ?>
        </div>
    </div>

    <div class="card-body border-bottom py-3">
        <div class="d-flex">
            <div class="text-secondary">
                Show
                <div class="mx-2 d-inline-block">
                    <select wire:model.live="perPage" class="form-select form-select-sm" aria-label="result per page">
                        <option value="5">5</option>
                        <option value="10">10</option>
                        <option value="15">15</option>
                        <option value="25">25</option>
                    </select>
                </div>
                entries
            </div>
            <div class="ms-auto text-secondary">
                Search:
                <div class="ms-2 d-inline-block">
                    <input type="text" wire:model.live="search" class="form-control form-control-sm" aria-label="Search invoice">
                </div>
            </div>
        </div>
    </div>

    <?php if (isset($component)) { $__componentOriginal3ecbb299d928ab1b0c1204ffec825529 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal3ecbb299d928ab1b0c1204ffec825529 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.spinner.loading-spinner','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('spinner.loading-spinner'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal3ecbb299d928ab1b0c1204ffec825529)): ?>
<?php $attributes = $__attributesOriginal3ecbb299d928ab1b0c1204ffec825529; ?>
<?php unset($__attributesOriginal3ecbb299d928ab1b0c1204ffec825529); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal3ecbb299d928ab1b0c1204ffec825529)): ?>
<?php $component = $__componentOriginal3ecbb299d928ab1b0c1204ffec825529; ?>
<?php unset($__componentOriginal3ecbb299d928ab1b0c1204ffec825529); ?>
<?php endif; ?>

    <div class="table-responsive">
        <table wire:loading.remove class="table table-bordered card-table table-vcenter text-nowrap datatable">
            <thead class="thead-light">
            <tr>
                <th class="align-middle text-center w-1">
                    <?php echo e(__('No.')); ?>

                </th>
                <th scope="col" class="align-middle text-center">
                    <a wire:click.prevent="sortBy('reference')" href="#" role="button">
                        <?php echo e(__('Quotation No.')); ?>

                        <?php echo $__env->make('inclues._sort-icon', ['field' => 'reference'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </a>
                </th>
                <th scope="col" class="align-middle text-center">
                    <a wire:click.prevent="sortBy('date')" href="#" role="button">
                        <?php echo e(__('Date')); ?>

                        <?php echo $__env->make('inclues._sort-icon', ['field' => 'date'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </a>
                </th>
                <th scope="col" class="align-middle text-center">
                    <a wire:click.prevent="sortBy('customer_name')" href="#" role="button">
                        <?php echo e(__('Customer name')); ?>

                        <?php echo $__env->make('inclues._sort-icon', ['field' => 'customer_name'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </a>
                </th>
                <th scope="col" class="align-middle text-center">
                    <a wire:click.prevent="sortBy('total_amount')" href="#" role="button">
                        <?php echo e(__('Total amount')); ?>

                        <?php echo $__env->make('inclues._sort-icon', ['field' => 'total_amount'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </a>
                </th>
                <th scope="col" class="align-middle text-center">
                    <a wire:click.prevent="sortBy('status')" href="#" role="button">
                        <?php echo e(__('Status')); ?>

                        <?php echo $__env->make('inclues._sort-icon', ['field' => 'status'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    </a>
                </th>
                <th scope="col" class="align-middle text-center">
                    <?php echo e(__('Action')); ?>

                </th>
            </tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $quotations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $quotation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td class="align-middle text-center">
                        <?php echo e($loop->iteration); ?>

                    </td>
                    <td class="align-middle text-center">
                        <?php echo e($quotation->reference); ?>

                    </td>
                    <td class="align-middle text-center">
                        <?php echo e($quotation->date->format('d-m-Y')); ?>

                    </td>
                    <td class="align-middle text-center">
                        <?php echo e($quotation->customer->name); ?>

                    </td>
                    <td class="align-middle text-center">
                        <?php echo e(Number::currency($quotation->total_amount, 'Tsh')); ?>

                    </td>
                    <td class="align-middle text-center">
                        
                        <span class="badge <?php echo e($quotation->status === \App\Enums\QuotationStatus::PENDING ? 'bg-orange' : ($quotation->status === \App\Enums\QuotationStatus::SENT ? 'bg-green' : 'bg-black')); ?> text-white text-uppercase">
                            <?php echo e($quotation->status->label()); ?>

                        </span>
                    </td>
                    <td class="align-middle text-center">
                        <?php if (isset($component)) { $__componentOriginala791c6284c2f598d6edc351a2663ce40 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala791c6284c2f598d6edc351a2663ce40 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button.show','data' => ['class' => 'btn-icon','route' => ''.e(route('quotations.show', $quotation->uuid)).'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('button.show'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'btn-icon','route' => ''.e(route('quotations.show', $quotation->uuid)).'']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala791c6284c2f598d6edc351a2663ce40)): ?>
<?php $attributes = $__attributesOriginala791c6284c2f598d6edc351a2663ce40; ?>
<?php unset($__attributesOriginala791c6284c2f598d6edc351a2663ce40); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala791c6284c2f598d6edc351a2663ce40)): ?>
<?php $component = $__componentOriginala791c6284c2f598d6edc351a2663ce40; ?>
<?php unset($__componentOriginala791c6284c2f598d6edc351a2663ce40); ?>
<?php endif; ?>
                        <?php if($quotation->status === \App\Enums\QuotationStatus::PENDING): ?>
                            
                            <?php if (isset($component)) { $__componentOriginal14da776fe77125410b0ab2f9f2cf8fcd = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal14da776fe77125410b0ab2f9f2cf8fcd = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button.complete','data' => ['class' => 'btn-icon','route' => ''.e(route('quotations.update', $quotation->uuid)).'','onclick' => 'return confirm(\'Are you sure to complete quotation no. '.e($quotation->reference).'?\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('button.complete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'btn-icon','route' => ''.e(route('quotations.update', $quotation->uuid)).'','onclick' => 'return confirm(\'Are you sure to complete quotation no. '.e($quotation->reference).'?\')']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal14da776fe77125410b0ab2f9f2cf8fcd)): ?>
<?php $attributes = $__attributesOriginal14da776fe77125410b0ab2f9f2cf8fcd; ?>
<?php unset($__attributesOriginal14da776fe77125410b0ab2f9f2cf8fcd); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal14da776fe77125410b0ab2f9f2cf8fcd)): ?>
<?php $component = $__componentOriginal14da776fe77125410b0ab2f9f2cf8fcd; ?>
<?php unset($__componentOriginal14da776fe77125410b0ab2f9f2cf8fcd); ?>
<?php endif; ?>
                            <?php if (isset($component)) { $__componentOriginalc9f266a4795c6091a36d539e9ac3ca65 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc9f266a4795c6091a36d539e9ac3ca65 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.button.delete','data' => ['class' => 'btn-icon','route' => ''.e(route('quotations.destroy', $quotation)).'','onclick' => 'return confirm(\'Are you sure to cancel Quotation NO. '.e($quotation->reference).'?\')']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('button.delete'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['class' => 'btn-icon','route' => ''.e(route('quotations.destroy', $quotation)).'','onclick' => 'return confirm(\'Are you sure to cancel Quotation NO. '.e($quotation->reference).'?\')']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc9f266a4795c6091a36d539e9ac3ca65)): ?>
<?php $attributes = $__attributesOriginalc9f266a4795c6091a36d539e9ac3ca65; ?>
<?php unset($__attributesOriginalc9f266a4795c6091a36d539e9ac3ca65); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc9f266a4795c6091a36d539e9ac3ca65)): ?>
<?php $component = $__componentOriginalc9f266a4795c6091a36d539e9ac3ca65; ?>
<?php unset($__componentOriginalc9f266a4795c6091a36d539e9ac3ca65); ?>
<?php endif; ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td class="align-middle text-center" colspan="8">
                        No results found
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="card-footer d-flex align-items-center">
        <p class="m-0 text-secondary">
            Showing <span><?php echo e($quotations->firstItem()); ?></span> to <span><?php echo e($quotations->lastItem()); ?></span> of <span><?php echo e($quotations->total()); ?></span> entries
        </p>

        <ul class="pagination m-0 ms-auto">
            <?php echo e($quotations->links()); ?>

        </ul>
    </div>
</div><?php /**PATH C:\rstoresV1R\busflow\resources\views\livewire\tables\quotation-table.blade.php ENDPATH**/ ?>