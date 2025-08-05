<template>
    <AdminLayout>
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col">
                                    <h2 class="fs-5 fw-bold mb-0">
                                        Data Peserta PMB
                                    </h2>
                                </div>
                                <div class="col-auto">
                                    <span class="badge bg-info me-2"
                                        >Total:
                                        {{ stats.total_peserta || 0 }}</span
                                    >
                                    <span class="badge bg-success me-2"
                                        >Lolos:
                                        {{
                                            stats.total_peserta_lolos || 0
                                        }}</span
                                    >
                                    <span class="badge bg-warning me-2"
                                        >Total Data:
                                        {{ total_peserta || 0 }}</span
                                    >
                                    <span
                                        v-if="api_status === 'error'"
                                        class="badge bg-danger"
                                    >
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="16"
                                            height="16"
                                            fill="currentColor"
                                            class="bi bi-exclamation-triangle me-1"
                                            viewBox="0 0 16 16"
                                        >
                                            <path
                                                d="M7.938 2.016A.13.13 0 0 1 8.002 2a.13.13 0 0 1 .063.016.146.146 0 0 1 .054.057l6.857 11.667c.036.06.035.124.002.183a.163.163 0 0 1-.054.06.116.116 0 0 1-.066.017H1.146a.115.115 0 0 1-.066-.017.163.163 0 0 1-.054-.06.176.176 0 0 1 .002-.183L7.884 2.073a.147.147 0 0 1 .054-.057zm1.044-.45a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566z"
                                            />
                                            <path
                                                d="M7.002 12a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 5.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995z"
                                            />
                                        </svg>
                                        API Error
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <!-- All Data Info -->
                            <div class="alert alert-success mb-3">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="16"
                                    height="16"
                                    fill="currentColor"
                                    class="bi bi-check-circle me-2"
                                    viewBox="0 0 16 16"
                                >
                                    <path
                                        d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z"
                                    />
                                    <path
                                        d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z"
                                    />
                                </svg>
                                <strong>Berhasil!</strong> Menampilkan SEMUA
                                {{ total_peserta || 0 }} peserta PMB dalam satu
                                halaman. Gunakan fitur pencarian untuk menemukan
                                peserta tertentu dengan cepat.
                            </div>

                            <!-- Search Bar -->
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                width="16"
                                                height="16"
                                                fill="currentColor"
                                                class="bi bi-search"
                                                viewBox="0 0 16 16"
                                            >
                                                <path
                                                    d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"
                                                />
                                            </svg>
                                        </span>
                                        <input
                                            type="text"
                                            class="form-control"
                                            placeholder="Cari berdasarkan nama..."
                                            v-model="searchQuery"
                                            @input="filterPeserta"
                                        />
                                    </div>
                                </div>
                                <div class="col-md-6 text-end">
                                    <button
                                        class="btn btn-outline-primary btn-sm"
                                        @click="sortByName"
                                    >
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="16"
                                            height="16"
                                            fill="currentColor"
                                            class="bi bi-sort-alpha-down me-1"
                                            viewBox="0 0 16 16"
                                        >
                                            <path
                                                fill-rule="evenodd"
                                                d="M10.082 5.629 9.664 7H8.598l1.789-5.332h1.234L13.402 7h-1.12l-.418-1.371h-1.781zm1.57-.785L11 2.687h-.047l-1.653 2.157h1.602z"
                                            />
                                            <path
                                                d="M12.96 14H9.028v-.691l2.579-3.72v-.054H9.098v-.867h3.785v.691l-2.567 3.72v.054h2.645V14zM.5 2.5a.5.5 0 0 0 0 1h7a.5.5 0 0 0 0-1h-7zm0 4a.5.5 0 0 0 0 1h4a.5.5 0 0 0 0-1h-4zm0 4a.5.5 0 0 0 0 1h7a.5.5 0 0 0 0-1h-7z"
                                            />
                                        </svg>
                                        {{
                                            isSorted
                                                ? "Urutkan Z-A"
                                                : "Urutkan A-Z"
                                        }}
                                    </button>
                                </div>
                            </div>

                            <!-- Error Message -->
                            <div class="row mb-3" v-if="api_status === 'error'">
                                <div class="col-12">
                                    <div
                                        class="alert alert-danger alert-dismissible fade show"
                                        role="alert"
                                    >
                                        <svg
                                            xmlns="http://www.w3.org/2000/svg"
                                            width="16"
                                            height="16"
                                            fill="currentColor"
                                            class="bi bi-exclamation-triangle me-2"
                                            viewBox="0 0 16 16"
                                        >
                                            <path
                                                d="M7.938 2.016A.13.13 0 0 1 8.002 2a.13.13 0 0 1 .063.016.146.146 0 0 1 .054.057l6.857 11.667c.036.06.035.124.002.183a.163.163 0 0 1-.054.06.116.116 0 0 1-.066.017H1.146a.115.115 0 0 1-.066-.017.163.163 0 0 1-.054-.06.176.176 0 0 1 .002-.183L7.884 2.073a.147.147 0 0 1 .054-.057zm1.044-.45a1.13 1.13 0 0 0-1.96 0L.165 13.233c-.457.778.091 1.767.98 1.767h13.713c.889 0 1.438-.99.98-1.767L8.982 1.566z"
                                            />
                                            <path
                                                d="M7.002 12a1 1 0 1 1 2 0 1 1 0 0 1-2 0zM7.1 5.995a.905.905 0 1 1 1.8 0l-.35 3.507a.552.552 0 0 1-1.1 0L7.1 5.995z"
                                            />
                                        </svg>
                                        <strong>Koneksi Error:</strong>
                                        {{
                                            error_message ||
                                            "Tidak dapat terhubung ke API PMB. Silakan coba lagi nanti."
                                        }}
                                        <button
                                            type="button"
                                            class="btn-close"
                                            data-bs-dismiss="alert"
                                        ></button>
                                    </div>
                                </div>
                            </div>

                            <!-- Results Info -->
                            <div class="row mb-3" v-if="searchQuery">
                                <div class="col-12">
                                    <small class="text-muted">
                                        Menampilkan
                                        {{ filteredPeserta.length }} dari
                                        {{ peserta.length }} peserta
                                        <span v-if="searchQuery"
                                            >untuk pencarian "{{
                                                searchQuery
                                            }}"</span
                                        >
                                    </small>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead class="thead-light">
                                        <tr>
                                            <th>No</th>
                                            <th>Foto</th>
                                            <th>Nama Lengkap</th>
                                            <th>Email</th>
                                            <th>Jenis Kelamin</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr
                                            v-for="(
                                                p, index
                                            ) in filteredPeserta"
                                            :key="p.email"
                                        >
                                            <td>{{ index + 1 }}</td>
                                            <td>
                                                <img
                                                    v-if="
                                                        p.foto_url &&
                                                        isValidImageUrl(
                                                            p.foto_url
                                                        )
                                                    "
                                                    :src="p.foto_url"
                                                    width="40"
                                                    height="40"
                                                    class="rounded-circle"
                                                    alt="Foto"
                                                    @error="handleImageError"
                                                    @load="handleImageLoad"
                                                />
                                                <span
                                                    v-else-if="
                                                        p.foto_url &&
                                                        !isValidImageUrl(
                                                            p.foto_url
                                                        )
                                                    "
                                                    class="badge bg-warning text-dark"
                                                    >URL Foto Invalid</span
                                                >
                                                <span
                                                    v-else
                                                    class="badge bg-secondary"
                                                    >Tidak Ada Foto</span
                                                >
                                            </td>
                                            <td>{{ p.nama }}</td>
                                            <td>{{ p.email }}</td>
                                            <td>
                                                {{
                                                    p.jenis_kelamin == "L"
                                                        ? "Laki-laki"
                                                        : "Perempuan"
                                                }}
                                            </td>
                                            <td>
                                                <span
                                                    :class="`badge bg-${
                                                        p.status_seleksi ==
                                                        'lolos'
                                                            ? 'success'
                                                            : 'secondary'
                                                    }`"
                                                >
                                                    {{
                                                        p.status_seleksi ||
                                                        "Belum Seleksi"
                                                    }}
                                                </span>
                                            </td>
                                        </tr>
                                        <tr v-if="filteredPeserta.length === 0">
                                            <td
                                                colspan="6"
                                                class="text-center text-muted"
                                            >
                                                <div v-if="searchQuery">
                                                    Tidak ada data peserta
                                                    dengan nama "{{
                                                        searchQuery
                                                    }}"
                                                </div>
                                                <div v-else>
                                                    Tidak ada data peserta PMB
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Data Summary -->
                            <div
                                class="d-flex justify-content-between align-items-center mt-3"
                            >
                                <div class="text-muted">
                                    Total {{ total_peserta || 0 }} peserta PMB
                                    ditampilkan
                                </div>
                                <div class="text-muted">
                                    <small
                                        >Data real-time dari website PMB</small
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script>
import AdminLayout from "@/Layouts/Admin.vue";

export default {
    name: "PesertaPmbIndex",
    components: {
        AdminLayout,
    },
    props: {
        peserta: {
            type: Array,
            default: () => [],
        },
        stats: {
            type: Object,
            default: () => ({}),
        },
        api_status: {
            type: String,
            default: "connected",
        },
        error_message: {
            type: String,
            default: "",
        },
        total_peserta: {
            type: Number,
            default: 0,
        },
        show_all_data: {
            type: Boolean,
            default: true,
        },
    },
    data() {
        return {
            searchQuery: "",
            filteredPeserta: [],
            isSorted: false,
        };
    },
    mounted() {
        this.filteredPeserta = [...this.peserta];
    },
    methods: {
        filterPeserta() {
            if (!this.searchQuery.trim()) {
                this.filteredPeserta = [...this.peserta];
            } else {
                const query = this.searchQuery.toLowerCase();
                this.filteredPeserta = this.peserta.filter(
                    (p) =>
                        p.nama.toLowerCase().includes(query) ||
                        p.email.toLowerCase().includes(query)
                );
            }
        },
        sortByName() {
            this.isSorted = !this.isSorted;
            this.filteredPeserta.sort((a, b) => {
                const nameA = a.nama.toLowerCase();
                const nameB = b.nama.toLowerCase();

                if (this.isSorted) {
                    return nameA.localeCompare(nameB);
                } else {
                    return nameB.localeCompare(nameA);
                }
            });
        },
        isValidImageUrl(url) {
            if (!url) return false;

            // Check if URL is valid
            try {
                const urlObj = new URL(url);
                return (
                    urlObj.protocol === "http:" || urlObj.protocol === "https:"
                );
            } catch (e) {
                return false;
            }
        },
        handleImageError(event) {
            // Replace broken image with error badge
            const img = event.target;
            const td = img.parentElement;

            // Create error badge
            const badge = document.createElement("span");
            badge.className = "badge bg-danger";
            badge.textContent = "Foto Error";

            // Replace image with badge
            td.innerHTML = "";
            td.appendChild(badge);
        },
        handleImageLoad(event) {
            // Image loaded successfully
            console.log("Image loaded:", event.target.src);
        },
    },
    watch: {
        peserta: {
            handler(newPeserta) {
                this.filteredPeserta = [...newPeserta];
            },
            immediate: true,
        },
    },
};
</script>
