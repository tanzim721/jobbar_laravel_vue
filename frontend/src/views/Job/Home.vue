<template>
    <div class="p-4">
        <h1>Welcome to JobBar</h1>
        <div v-if="jobs.length===0">No job found</div>

        <table class="table min-w-full mb-4" style="border-collapse: collapse; width: 100%;">
            <thead class="bg-gray-200">
                <tr class="text-center text-gray-600">
                    <th class="px-4 py-2">#</th>
                    <th class="px-4 py-2">Job Title</th>
                    <th class="px-4 py-2">Description</th>
                    <th class="px-4 py-2">Posted On</th>
                    <th class="px-4 py-2">Company</th>
                    <th class="px-4 py-2">Location</th>
                    <th class="px-4 py-2">Salary</th>
                    <th class="px-4 py-2">Type</th>
                </tr>
            </thead>
            <tbody class="bg-white" style="border: 1px solid #ddd;">
                <tr v-for="job in jobs" :key="job.id" style="border: 1px solid #ddd;padding: 2px;">
                    <td class="border px-4 py-2 text-center">{{ jobs.indexOf(job) + 1 }}</td>
                    <td class="border px-4 py-2">{{ job.title }}</td>
                    <td class="border px-4 py-2">{{ job.description }}</td>
                    <td class="border px-4 py-2">{{ job.created_at }}</td>
                    <td class="border px-4 py-2">{{ job.company_name }}</td>
                    <td class="border px-4 py-2">{{ job.location }}</td>
                    <td class="border px-4 py-2">{{ job.salary }}</td>
                    <td class="border px-4 py-2">{{ job.type }}</td>
                </tr>
            </tbody>

        </table>
        
    </div>
</template>

<script setup>
    import { onMounted, ref } from 'vue';
    import api from '../../services/api';

    const jobs = ref([]);

    onMounted(async () => {
        try {
            const res = await api.get('/jobs');
            jobs.value = res.data.data;
        } catch (error) {
            console.error('Error fetching jobs:', error);
        }
    })
</script>
