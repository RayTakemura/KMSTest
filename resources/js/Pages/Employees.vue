<script>
import { router } from '@inertiajs/vue3';

export default {
    props: {
        employees: {
            type: Array,
            default: () => []
        }
    },
    data() {
        return {
            employeeList: this.employees,
            searchQuery: '',
            isSearchActive: false,
            showDeleteDialog: false,
            employeeToDelete: null
        }
    },
    methods: {
        async fetchEmployees() {
            try {
                const response = await fetch('/api/allEmployees');
                const data = await response.json();
                this.employeeList = data;
                this.isSearchActive = false;
            } catch (error) {
                console.error('Error fetching employees:', error);
            }
        },
        async searchEmployees() {
            if (!this.searchQuery.trim()) {
                return;
            }
            try {
                const response = await fetch(`/api/searchEmployees?query=${encodeURIComponent(this.searchQuery)}`);
                const data = await response.json();
                this.employeeList = data;
                this.isSearchActive = true;
            } catch (error) {
                console.error('Error searching employees:', error);
            }
        },
        clearSearch() {
            this.searchQuery = '';
            this.fetchEmployees();
        },
        addNewEmployee() {
            router.visit('/employees/create');
        },
        editEmployee(employee) {
            router.visit(`/employees/${employee.id}`);
        },
        deleteEmployee(employee) {
            this.employeeToDelete = employee;
            this.showDeleteDialog = true;
        },
        async confirmDelete() {
            if (!this.employeeToDelete) return;

            console.log("Deleting")
            try {
                const response = await fetch('/api/deleteEmployee', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: this.employeeToDelete.id })
                });

                if (response.ok) {
                    // Remove employee from local list
                    this.employeeList = this.employeeList.filter(emp => emp.id !== this.employeeToDelete.id);
                    this.showDeleteDialog = false;
                    this.employeeToDelete = null;
                } else {
                    console.error('Failed to delete employee');
                }
            } catch (error) {
                console.error('Error deleting employee:', error);
            }
        },
        cancelDelete() {
            this.showDeleteDialog = false;
            this.employeeToDelete = null;
        }
    }
}
</script>
<template>
    <div class="p-6 max-w-7xl mx-auto">
        <h1 class="text-3xl font-bold mb-6">Employees</h1>
        <div class="mb-4 flex justify-between items-center">
            <Button label="Add New" icon="pi pi-plus" severity="success" @click="addNewEmployee" />
            <div class="flex gap-2">
                <IconField>
                    <InputIcon class="pi pi-search" />
                    <InputText v-model="searchQuery" placeholder="Search employees..." class="w-96"
                        @keyup.enter="searchEmployees" />
                </IconField>
                <Button label="Search" icon="pi pi-search" @click="searchEmployees" />
                <Button v-if="isSearchActive" label="Clear" icon="pi pi-times" severity="secondary"
                    @click="clearSearch" />
            </div>
        </div>
        <DataTable :value="employeeList" paginator :rows="30" tableStyle="min-width: 50rem">
            <Column sortable field="name" header="Name"></Column>
            <Column sortable field="email" header="Email"></Column>
            <Column sortable field="department" header="Department"></Column>
            <Column sortable field="position" header="Position"></Column>
            <Column sortable field="hire_date" header="Hire Date"></Column>
            <Column sortable field="salary" header="Salary">
                <template #body="slotProps">
                    ${{ slotProps.data.salary }}
                </template>
            </Column>
            <Column sortable field="status" header="Status"></Column>
            <Column header="Actions" :style="{ width: '150px', minWidth: '150px' }">
                <template #body="slotProps">
                    <Button icon="pi pi-pencil" severity="info" @click="editEmployee(slotProps.data)" class="mr-2" />
                    <Button icon="pi pi-trash" severity="danger" @click="deleteEmployee(slotProps.data)" />
                </template>
            </Column>
        </DataTable>

        <!-- Delete Confirmation Dialog -->
        <Dialog v-model:visible="showDeleteDialog" modal header="Confirm Delete" :style="{ width: '30rem' }">
            <div class="flex items-center gap-4 mb-4">
                <i class="pi pi-exclamation-triangle text-4xl text-red-500"></i>
                <span v-if="employeeToDelete">
                    Are you sure you want to delete <strong>{{ employeeToDelete.name }}</strong>?
                </span>
            </div>
            <div class="flex justify-end gap-2">
                <Button label="Cancel" severity="secondary" @click="cancelDelete" />
                <Button label="Delete" severity="danger" @click="confirmDelete" />
            </div>
        </Dialog>
    </div>
</template>
