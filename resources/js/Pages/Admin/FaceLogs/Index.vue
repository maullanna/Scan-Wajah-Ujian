<template>
    <Head>
        <title>Face Verification Logs - Admin Dashboard</title>
    </Head>

    <div class="container-fluid px-3 px-md-4 py-3">
        <!-- Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">
                        <i class="fas fa-camera me-2"></i>
                        Face Verification Logs
                    </h4>
                    <div class="d-flex gap-2">
                        <button
                            @click="refreshData"
                            class="btn btn-outline-primary btn-sm"
                        >
                            <i class="fas fa-sync-alt me-1"></i>Refresh
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-12 col-md-2 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <h3 class="text-primary mb-1">{{ stats.total }}</h3>
                        <p class="text-muted mb-0 small">Total Verifikasi</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-2 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <h3 class="text-success mb-1">{{ stats.match }}</h3>
                        <p class="text-muted mb-0 small">Match</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-2 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <h3 class="text-danger mb-1">{{ stats.mismatch }}</h3>
                        <p class="text-muted mb-0 small">Mismatch</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-2 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <h3 class="text-info mb-1">
                            {{ stats.match_percentage }}%
                        </h3>
                        <p class="text-muted mb-0 small">Success Rate</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-2 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <h3 class="text-warning mb-1">{{ stats.today }}</h3>
                        <p class="text-muted mb-0 small">Hari Ini</p>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-2 mb-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <h3 class="text-secondary mb-1">
                            {{ stats.this_week }}
                        </h3>
                        <p class="text-muted mb-0 small">Minggu Ini</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Status</label>
                                <select
                                    v-model="filters.status"
                                    class="form-select"
                                    @change="filterLogs"
                                >
                                    <option value="">Semua Status</option>
                                    <option value="true">Match</option>
                                    <option value="false">Mismatch</option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Tipe</label>
                                <select
                                    v-model="filters.type"
                                    class="form-select"
                                    @change="filterLogs"
                                >
                                    <option value="">Semua Tipe</option>
                                    <option value="initial_verification">
                                        Verifikasi Awal
                                    </option>
                                    <option value="periodic_monitoring">
                                        Monitoring Periodik
                                    </option>
                                    <option value="tab_switch">
                                        Tab Switch
                                    </option>
                                </select>
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Tanggal Mulai</label>
                                <input
                                    type="date"
                                    v-model="filters.start_date"
                                    class="form-control"
                                    @change="filterLogs"
                                />
                            </div>
                            <div class="col-md-3 mb-3">
                                <label class="form-label">Tanggal Akhir</label>
                                <input
                                    type="date"
                                    v-model="filters.end_date"
                                    class="form-control"
                                    @change="filterLogs"
                                />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Logs Table -->
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Peserta</th>
                                        <th>Status</th>
                                        <th>Tipe</th>
                                        <th>Distance</th>
                                        <th>Foto Referensi</th>
                                        <th>Foto Capture</th>
                                        <th>Waktu</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr
                                        v-for="(log, index) in logs.data"
                                        :key="log.id"
                                    >
                                        <td>
                                            {{
                                                (logs.current_page - 1) *
                                                    logs.per_page +
                                                index +
                                                1
                                            }}
                                        </td>
                                        <td>
                                            <div v-if="log.student">
                                                <strong>{{
                                                    log.student.name
                                                }}</strong>
                                                <br />
                                                <small class="text-muted">{{
                                                    log.student.email
                                                }}</small>
                                            </div>
                                            <span v-else class="text-muted"
                                                >Data tidak tersedia</span
                                            >
                                        </td>
                                        <td>
                                            <span
                                                v-if="log.type === 'tab_switch'"
                                                class="badge bg-warning text-dark"
                                            >
                                                <i
                                                    class="fas fa-external-link-alt me-1"
                                                ></i
                                                >Tab Switch
                                            </span>
                                            <span
                                                v-else-if="log.match"
                                                class="badge bg-success"
                                            >
                                                <i class="fas fa-check me-1"></i
                                                >Match
                                            </span>
                                            <span
                                                v-else
                                                class="badge bg-danger"
                                            >
                                                <i class="fas fa-times me-1"></i
                                                >Mismatch
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                {{ getTypeLabel(log.type) }}
                                            </span>
                                        </td>
                                        <td>
                                            <span
                                                v-if="log.distance !== null"
                                                class="text-muted"
                                            >
                                                {{ log.distance }}
                                            </span>
                                            <span v-else class="text-muted"
                                                >-</span
                                            >
                                        </td>
                                        <td>
                                            <img
                                                v-if="log.ref_path"
                                                :src="log.ref_path"
                                                class="rounded"
                                                width="40"
                                                height="40"
                                                style="object-fit: cover"
                                                @click="
                                                    showImageModal(
                                                        log.ref_path,
                                                        'Foto Referensi'
                                                    )
                                                "
                                                role="button"
                                            />
                                            <span v-else class="text-muted"
                                                >-</span
                                            >
                                        </td>
                                        <td>
                                            <img
                                                v-if="log.capture_path"
                                                :src="log.capture_path"
                                                class="rounded"
                                                width="40"
                                                height="40"
                                                style="object-fit: cover"
                                                @click="
                                                    showImageModal(
                                                        log.capture_path,
                                                        'Foto Capture'
                                                    )
                                                "
                                                role="button"
                                            />
                                            <span v-else class="text-muted"
                                                >-</span
                                            >
                                        </td>
                                        <td>
                                            <small>{{
                                                formatDateTime(log.created_at)
                                            }}</small>
                                        </td>
                                        <td>
                                            <button
                                                @click="showLogDetail(log)"
                                                class="btn btn-sm btn-outline-primary"
                                            >
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div
                            class="d-flex justify-content-between align-items-center mt-3"
                        >
                            <div class="text-muted">
                                Menampilkan {{ logs.from || 0 }} -
                                {{ logs.to || 0 }} dari {{ logs.total }} data
                            </div>
                            <nav v-if="logs.last_page > 1">
                                <ul class="pagination pagination-sm mb-0">
                                    <li
                                        v-for="page in logs.links"
                                        :key="page.label"
                                        :class="[
                                            'page-item',
                                            {
                                                active: page.active,
                                                disabled: !page.url,
                                            },
                                        ]"
                                    >
                                        <a
                                            v-if="page.url"
                                            @click="goToPage(page.url)"
                                            class="page-link"
                                            href="javascript:void(0)"
                                        >
                                            {{ page.label }}
                                        </a>
                                        <span v-else class="page-link">{{
                                            page.label
                                        }}</span>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Image Modal -->
        <div class="modal fade" id="imageModal" tabindex="-1" ref="imageModal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ modalTitle }}</h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                        ></button>
                    </div>
                    <div class="modal-body text-center">
                        <img
                            :src="modalImage"
                            class="img-fluid rounded"
                            alt="Preview"
                        />
                    </div>
                </div>
            </div>
        </div>

        <!-- Log Detail Modal -->
        <div
            class="modal fade"
            id="logDetailModal"
            tabindex="-1"
            ref="logDetailModal"
        >
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Detail Log Verifikasi</h5>
                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                        ></button>
                    </div>
                    <div class="modal-body" v-if="selectedLog">
                        <div class="row">
                            <div class="col-md-6">
                                <h6>Informasi Peserta</h6>
                                <table class="table table-sm">
                                    <tr>
                                        <td>Nama</td>
                                        <td>
                                            {{
                                                selectedLog.student?.name ||
                                                "Tidak tersedia"
                                            }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Email</td>
                                        <td>
                                            {{
                                                selectedLog.student?.email ||
                                                "Tidak tersedia"
                                            }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Status</td>
                                        <td>
                                            <span
                                                v-if="selectedLog.match"
                                                class="badge bg-success"
                                                >Match</span
                                            >
                                            <span v-else class="badge bg-danger"
                                                >Mismatch</span
                                            >
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Tipe</td>
                                        <td>
                                            {{ getTypeLabel(selectedLog.type) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Distance</td>
                                        <td>
                                            {{ selectedLog.distance || "-" }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Waktu</td>
                                        <td>
                                            {{
                                                formatDateTime(
                                                    selectedLog.created_at
                                                )
                                            }}
                                        </td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6">
                                <h6>Foto</h6>
                                <div class="row">
                                    <div class="col-6">
                                        <p class="small text-muted">
                                            Referensi
                                        </p>
                                        <img
                                            v-if="selectedLog.ref_path"
                                            :src="selectedLog.ref_path"
                                            class="img-fluid rounded mb-2"
                                        />
                                        <p v-else class="text-muted small">
                                            Tidak tersedia
                                        </p>
                                    </div>
                                    <div class="col-6">
                                        <p class="small text-muted">Capture</p>
                                        <img
                                            v-if="selectedLog.capture_path"
                                            :src="selectedLog.capture_path"
                                            class="img-fluid rounded mb-2"
                                        />
                                        <p v-else class="text-muted small">
                                            Tidak tersedia
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import LayoutAdmin from "../../../Layouts/Admin.vue";
import { Head } from "@inertiajs/vue3";

export default {
    layout: LayoutAdmin,
    components: {
        Head,
    },
    props: {
        logs: Object,
        stats: Object,
    },
    data() {
        return {
            filters: {
                status: "",
                type: "",
                start_date: "",
                end_date: "",
            },
            modalImage: "",
            modalTitle: "",
            selectedLog: null,
        };
    },
    methods: {
        formatDateTime(datetime) {
            if (!datetime) return "-";
            const options = {
                day: "numeric",
                month: "long",
                year: "numeric",
                hour: "2-digit",
                minute: "2-digit",
                second: "2-digit",
            };
            return new Date(datetime).toLocaleDateString("id-ID", options);
        },
        getTypeLabel(type) {
            const labels = {
                initial_verification: "Verifikasi Awal",
                periodic_monitoring: "Monitoring Periodik",
                tab_switch: "Tab Switch",
            };
            return labels[type] || type;
        },
        filterLogs() {
            const params = new URLSearchParams();
            Object.keys(this.filters).forEach((key) => {
                if (this.filters[key]) {
                    params.append(key, this.filters[key]);
                }
            });

            this.$inertia.get("/admin/face-logs?" + params.toString());
        },
        goToPage(url) {
            const page = new URL(url).searchParams.get("page");
            const params = new URLSearchParams(window.location.search);
            params.set("page", page);
            this.$inertia.get("/admin/face-logs?" + params.toString());
        },
        refreshData() {
            this.$inertia.reload();
        },
        showImageModal(imageSrc, title) {
            this.modalImage = imageSrc;
            this.modalTitle = title;
            const modal = new bootstrap.Modal(this.$refs.imageModal);
            modal.show();
        },
        showLogDetail(log) {
            this.selectedLog = log;
            const modal = new bootstrap.Modal(this.$refs.logDetailModal);
            modal.show();
        },
    },
};
</script>

<style scoped>
.table img {
    cursor: pointer;
    transition: transform 0.2s;
}
.table img:hover {
    transform: scale(1.1);
}
</style>
