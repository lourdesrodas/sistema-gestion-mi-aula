<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            <?php echo e(__('Dashboard del Administrador')); ?>

        </h2>
     <?php $__env->endSlot(); ?>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <!-- Aquí es donde se inserta el código de la tabla de alumnos -->
                <div class="p-6 text-gray-900">
                    <a href="<?php echo e(route('admin.alumnos')); ?>" class="inline-block bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded mb-6">
                        📋 Ver listado completo de alumnos inscriptos
                    </a>

                    <h1 class="text-3xl font-bold text-gray-800 mb-6">Alumnos Registrados</h1>
                    <hr class="mb-6 border-gray-200">

                    <!-- 👇 Enlace simple para probar -->
                    <p><a href="<?php echo e(route('admin.alumnos')); ?>">Ver listado completo de alumnos</a></p>

                    <!-- Comienza la tabla de alumnos -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white rounded-lg shadow overflow-hidden">
                            <thead class="bg-gray-200">
                                <tr>
                                    <!-- Encabezados de la tabla -->
                                    <th class="py-3 px-4 text-left font-semibold text-gray-600 uppercase tracking-wider">ID</th>
                                    <th class="py-3 px-4 text-left font-semibold text-gray-600 uppercase tracking-wider">Nombre Completo</th>
                                    <th class="py-3 px-4 text-left font-semibold text-gray-600 uppercase tracking-wider">Perfil</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                
            
                                <?php $__empty_1 = true; $__currentLoopData = $students; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $students): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr>
                                    <td class="py-4 px-4 text-sm text-gray-700"><?php echo e($students->id); ?></td>
                                    <td class="py-4 px-4 text-sm text-gray-700"><?php echo e($students->name); ?></td>
                                    <td class="py-4 px-4 text-sm">
                                        <!-- Enlace al perfil del alumno.
                                             Asegúrate de que la ruta 'profile.show' esté definida en tu archivo routes/web.php -->
                                        <a href="<?php echo e(route('profile.show', $students->id)); ?>" class="text-blue-500 hover:text-blue-600 font-medium">
                                            Ver Perfil
                                        </a>
                                    </td>
                                </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <!-- Si no hay alumnos registrados, se muestra este mensaje -->
                                <tr>
                                    <td colspan="3" class="py-8 text-center text-gray-500 text-sm italic">
                                        No hay alumnos registrados aún.
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\programacion\Mi-aula\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>