import { ref, computed, watch } from 'vue'
import { router } from '@inertiajs/vue3'

export interface DraggableTask {
    id: number
    name: string
    type: 'mahasiswa'
    assignment_status?: 'draft' | 'published'
    published_at?: string | null
    photo?: string | null
    tasks: never[]
}

export interface DraggableDosen {
    id: number
    name: string
    type: 'dosen'
    photo?: string | null
    tasks: DraggableTask[]
}

export function usePenentuanPembimbingActions(
    props: {
        dosens: DraggableDosen[]
        unassignedStudents: DraggableTask[]
        isActivePeriode: boolean
    },
    modals: {
        openSwitchPeriodeModal: (periodeId: number) => void
        openCancelChangesModal: () => void
        openPublishModal: () => void
    },
) {
    const unassignedList = ref<DraggableTask[]>([...props.unassignedStudents])
    const dosenList = ref<DraggableDosen[]>([...props.dosens])
    const dragging = ref(false)

    const pendingChanges = ref<Map<number, number | null>>(new Map())
    const hasPendingChanges = computed(() => pendingChanges.value.size > 0)

    const draftAssignments = computed(() => {
        const drafts: number[] = []
        dosenList.value.forEach(dosen => {
            dosen.tasks.forEach(mhs => {
                if (mhs.assignment_status === 'draft') {
                    drafts.push(mhs.id)
                }
            })
        })
        return drafts
    })

    watch(
        () => [props.unassignedStudents, props.dosens],
        () => {
            unassignedList.value = [...props.unassignedStudents]
            dosenList.value = [...props.dosens]
            pendingChanges.value.clear()
        },
        { deep: true },
    )

    const totalMahasiswa = computed(() => {
        const assigned = dosenList.value.reduce(
            (sum, dosen) => sum + dosen.tasks.length,
            0,
        )
        return assigned + unassignedList.value.length
    })

    const publishedCount = computed(() => {
        let count = 0
        dosenList.value.forEach(dosen => {
            count += dosen.tasks.filter(
                mhs => mhs.assignment_status === 'published',
            ).length
        })
        return count
    })

    const draftCount = computed(() => {
        return draftAssignments.value.length
    })

    const switchPeriode = (periodeId: number) => {
        if (hasPendingChanges.value) {
            modals.openSwitchPeriodeModal(periodeId)
            return
        }
        executeSwitchPeriode(periodeId)
    }

    const executeSwitchPeriode = (periodeId: number) => {
        router.get(
            route('penentuan-pembimbing.index'),
            { periode_id: periodeId },
            {
                preserveState: false,
                preserveScroll: false,
            },
        )
    }

    const onChange = (event: any, dosenId: number | null = null) => {
        if (!props.isActivePeriode) {
            console.warn('Drag & drop tidak diizinkan untuk periode non-aktif')
            return
        }

        if (event.added) {
            const element = event.added.element
            pendingChanges.value.set(element.id, dosenId)
        }
    }

    const saveDraft = () => {
        if (pendingChanges.value.size === 0) {
            alert('Tidak ada perubahan yang perlu disimpan.')
            return
        }

        // Group by dosen_id
        const groupedChanges = new Map<number | null, number[]>()
        pendingChanges.value.forEach((dosenId, pendaftaranId) => {
            if (!groupedChanges.has(dosenId)) {
                groupedChanges.set(dosenId, [])
            }
            groupedChanges.get(dosenId)!.push(pendaftaranId)
        })

        // Send request per dosen
        const requests: Promise<void>[] = []
        groupedChanges.forEach((pendaftaranIds, dosenId) => {
            if (dosenId === null) {
                // Skip unassign
                return
            }

            const promise = new Promise<void>((resolve, reject) => {
                router.post(
                    route('penentuan-pembimbing.draft-assign'),
                    {
                        pendaftaran_ids: pendaftaranIds,
                        dosen_id: dosenId,
                    },
                    {
                        preserveScroll: true,
                        onSuccess: () => {
                            resolve()
                        },
                        onError: errors => {
                            console.error(errors)
                            reject(errors)
                        },
                    },
                )
            })
            requests.push(promise)
        })

        Promise.all(requests)
            .then(() => {
                pendingChanges.value.clear()
                router.reload({ only: ['dosens', 'unassignedStudents'] })
            })
            .catch(() => {
                alert(
                    'Gagal menyimpan draft. Periksa console untuk detail error.',
                )
            })
    }

    const cancelChanges = () => {
        if (hasPendingChanges.value) {
            modals.openCancelChangesModal()
        }
    }

    const executeCancelChanges = () => {
        unassignedList.value = [...props.unassignedStudents]
        dosenList.value = [...props.dosens]
        pendingChanges.value.clear()
    }

    const publishAssignments = () => {
        if (draftAssignments.value.length === 0) {
            alert('Tidak ada draft assignment yang bisa dipublish.')
            return
        }
        modals.openPublishModal()
    }

    const executePublishAssignments = () => {
        router.post(
            route('penentuan-pembimbing.publish'),
            {
                pendaftaran_ids: draftAssignments.value,
            },
            {
                preserveScroll: true,
                onSuccess: () => {
                    router.reload({ only: ['dosens', 'unassignedStudents'] })
                },
                onError: errors => {
                    console.error(errors)
                    alert('Gagal publish assignment.')
                },
            },
        )
    }

    return {
        unassignedList,
        dosenList,
        dragging,
        pendingChanges,
        hasPendingChanges,
        draftAssignments,
        totalMahasiswa,
        publishedCount,
        draftCount,
        onChange,
        switchPeriode,
        executeSwitchPeriode,
        saveDraft,
        cancelChanges,
        executeCancelChanges,
        publishAssignments,
        executePublishAssignments,
    }
}
