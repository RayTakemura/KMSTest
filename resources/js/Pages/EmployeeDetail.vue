<script>
import { router } from '@inertiajs/vue3';

export default {
    props: {
        employee: {
            type: Object,
            required: true
        }
    },
    data() {
        return {
            form: {
                name: this.employee.name || '',
                email: this.employee.email || '',
                department: this.employee.department || '',
                position: this.employee.position || '',
                hire_date: this.employee.hire_date || '',
                salary: this.employee.salary || '',
                status: this.employee.status || ''
            },
            originalData: null,
            isSaving: false,
            errors: {
                name: '',
                email: '',
                department: '',
                position: '',
                hire_date: '',
                salary: '',
                status: ''
            }
        }
    },
    mounted() {
        this.createSnapshot();
    },
    methods: {
        createSnapshot() {
            this.originalData = {
                name: this.employee.name || '',
                email: this.employee.email || '',
                department: this.employee.department || '',
                position: this.employee.position || '',
                hire_date: this.employee.hire_date || '',
                salary: this.employee.salary || '',
                status: this.employee.status || ''
            };
        },
        validateForm() {
            // Clear previous errors
            this.errors = {
                name: '',
                email: '',
                department: '',
                position: '',
                hire_date: '',
                salary: '',
                status: ''
            };

            let isValid = true;

            // Validate name
            if (!this.form.name || this.form.name.trim() === '') {
                this.errors.name = 'Name is required';
                isValid = false;
            }

            // Validate email
            if (!this.form.email || this.form.email.trim() === '') {
                this.errors.email = 'Email is required';
                isValid = false;
            } else {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(this.form.email)) {
                    this.errors.email = 'Please enter a valid email address';
                    isValid = false;
                }
            }

            // Validate department
            if (!this.form.department || this.form.department.trim() === '') {
                this.errors.department = 'Department is required';
                isValid = false;
            }

            // Validate position
            if (!this.form.position || this.form.position.trim() === '') {
                this.errors.position = 'Position is required';
                isValid = false;
            }

            // Validate hire_date
            if (!this.form.hire_date || this.form.hire_date.trim() === '') {
                this.errors.hire_date = 'Hire date is required';
                isValid = false;
            }

            // Validate salary
            if (!this.form.salary || this.form.salary === '') {
                this.errors.salary = 'Salary is required';
                isValid = false;
            }

            // Validate status
            if (!this.form.status || this.form.status.trim() === '') {
                this.errors.status = 'Status is required';
                isValid = false;
            }

            return isValid;
        },
        saveEmployee() {
            if (!this.validateForm()) {
                return;
            }

            this.isSaving = true;
            router.put(`/employees/${this.employee.id}`, this.form, {
                onSuccess: () => {
                    this.isSaving = false;
                    this.createSnapshot();
                },
                onError: (errors) => {
                    this.isSaving = false;
                    console.error('Error saving employee:', errors);
                }
            });
        },
        cancelEdit() {
            if (this.originalData) {
                this.form = { ...this.originalData };
            }
        }
    }
}
</script>

<template>
    <div class="p-6 max-w-4xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Employee Details</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Name -->
            <div class="flex flex-col gap-2">
                <label for="name" class="font-semibold">Name</label>
                <InputText id="name" v-model="form.name" :invalid="!!errors.name" />
                <small v-if="errors.name" class="text-red-500">{{ errors.name }}</small>
            </div>

            <!-- Email -->
            <div class="flex flex-col gap-2">
                <label for="email" class="font-semibold">Email</label>
                <InputText id="email" v-model="form.email" type="email" :invalid="!!errors.email" />
                <small v-if="errors.email" class="text-red-500">{{ errors.email }}</small>
            </div>

            <!-- Department -->
            <div class="flex flex-col gap-2">
                <label for="department" class="font-semibold">Department</label>
                <InputText id="department" v-model="form.department" :invalid="!!errors.department" />
                <small v-if="errors.department" class="text-red-500">{{ errors.department }}</small>
            </div>

            <!-- Position -->
            <div class="flex flex-col gap-2">
                <label for="position" class="font-semibold">Position</label>
                <InputText id="position" v-model="form.position" :invalid="!!errors.position" />
                <small v-if="errors.position" class="text-red-500">{{ errors.position }}</small>
            </div>

            <!-- Hire Date -->
            <div class="flex flex-col gap-2">
                <label for="hire_date" class="font-semibold">Hire Date</label>
                <InputText id="hire_date" v-model="form.hire_date" type="date" :invalid="!!errors.hire_date" />
                <small v-if="errors.hire_date" class="text-red-500">{{ errors.hire_date }}</small>
            </div>

            <!-- Salary -->
            <div class="flex flex-col gap-2">
                <label for="salary" class="font-semibold">Salary</label>
                <InputGroup>
                    <InputGroupAddon>$</InputGroupAddon>
                    <InputText id="salary" v-model="form.salary" type="number" step="0.01" :invalid="!!errors.salary" />
                </InputGroup>
                <small v-if="errors.salary" class="text-red-500">{{ errors.salary }}</small>
            </div>

            <!-- Status -->
            <div class="flex flex-col gap-2">
                <label for="status" class="font-semibold">Status</label>
                <InputText id="status" v-model="form.status" :invalid="!!errors.status" />
                <small v-if="errors.status" class="text-red-500">{{ errors.status }}</small>
            </div>

            <!-- Created At (Read-only) -->
            <div class="flex flex-col gap-2">
                <label for="created_at" class="font-semibold">Created At</label>
                <InputText id="created_at" :value="employee.created_at" disabled />
            </div>

            <!-- Updated At (Read-only) -->
            <div class="flex flex-col gap-2">
                <label for="updated_at" class="font-semibold">Updated At</label>
                <InputText id="updated_at" :value="employee.updated_at" disabled />
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-3 mt-8">
            <Button label="Save" icon="pi pi-check" severity="success" @click="saveEmployee" :disabled="isSaving" />
            <Button label="Cancel" icon="pi pi-times" severity="secondary" @click="cancelEdit" :disabled="isSaving" />
        </div>
    </div>
</template>
