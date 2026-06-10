<?php $__env->startSection('content'); ?>

<div class="container mx-auto py-8">

    <h2 class="text-3xl font-bold mb-6">
        Halo, <?php echo e(auth()->user()->name); ?> 👋
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-gray-500">Pesanan Aktif</p>
            <h3 class="text-3xl font-bold text-yellow-600">
                <?php echo e($activeOrders); ?>

            </h3>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-gray-500">Pesanan Selesai</p>
            <h3 class="text-3xl font-bold text-green-600">
                <?php echo e($completedOrders); ?>

            </h3>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <p class="text-gray-500">Total Pesanan</p>
            <h3 class="text-3xl font-bold text-[#6B3A2A]">
                <?php echo e($orders->count()); ?>

            </h3>
        </div>

    </div>

    <div class="bg-white rounded-xl shadow p-6">

        <h3 class="font-bold text-xl mb-4">
            Riwayat Pesanan
        </h3>

        <table class="w-full">

            <thead>
                <tr class="border-b">
                    <th class="text-left py-2">No Order</th>
                    <th class="text-left py-2">Tanggal</th>
                    <th class="text-left py-2">Total</th>
                    <th class="text-left py-2">Status</th>
                </tr>
            </thead>

            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr class="border-b">
                    <td class="py-3"><?php echo e($order->order_number); ?></td>
                    <td class="py-3"><?php echo e($order->created_at->format('d/m/Y')); ?></td>
                    <td class="py-3">
                        Rp <?php echo e(number_format($order->total_price,0,',','.')); ?>

                    </td>
                    <td class="py-3">
                        <?php echo e(ucfirst($order->status)); ?>

                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="4" class="py-4 text-center">
                        Belum ada pesanan
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>

        </table>

    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\bake-n-bite\resources\views/dashboard.blade.php ENDPATH**/ ?>