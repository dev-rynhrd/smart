/**
 * timelineNoteLocalization.ts
 *
 * Pure helper for identifying and localizing backend request status log notes
 * in the front-end stepper (especially manual borrowing finish and return actions),
 * returning appropriate step title and localized HTML-formatted description.
 */

export interface LocalizedTimelineLog {
  title?: string;
  description: string;
}

export function parseAndLocalizeTimelineNote(
  note: string | null | undefined,
  t: (key: string, params?: Record<string, any>) => string,
  isAssignment = false,
  typeLabel?: string,
  actorName?: string | null
): LocalizedTimelineLog | null {
  if (!note || typeof note !== 'string') {
    return null;
  }

  const trimmed = note.trim();

  // 0. Opname Transfer completion
  // Example: "Assignment selesai melalui transfer Asset Opname ke I Putu Sri Randha Yoga (265656)."
  const opnameTransferRegex = /^Assignment\s+selesai\s+melalui\s+transfer\s+Asset\s+Opname\s+ke\s+(.+?)(?:\s*\(([^)]+)\))?\.?$/i;
  const matchOpnameTransfer = trimmed.match(opnameTransferRegex);
  if (matchOpnameTransfer) {
    const newUserRaw = matchOpnameTransfer[1].trim();
    const adminRaw = (actorName || '').trim() || 'Admin';
    const effectiveType = (typeLabel || '').trim() || (isAssignment ? 'Assignment (LT)' : 'Borrowing');

    const userSpan = `<span class="font-bold text-foreground">${newUserRaw}</span>`;
    const adminSpan = `<span class="font-bold text-foreground">${adminRaw}</span>`;

    return {
      title: t('fulfillment.opnameTransferCompletedTitle', { type: effectiveType }),
      description: t('fulfillment.opnameTransferCompletedDesc', {
        type: effectiveType,
        user: userSpan,
        admin: adminSpan,
      }),
    };
  }

  // 0b. Opname Transfer to Location completion
  // Example: "Assignment karyawan dipindahkan ke Assignment Lokasi Graha RE 1, Lantai 4 (PIC: Rizky Saputra) berdasarkan hasil Asset Opname oleh Muhamad Radifa Azizi."
  const opnameToLocationRegex = /^Assignment\s+karyawan\s+dipindahkan\s+ke\s+Assignment\s+Lokasi(?:\s+(.+?))?\s+\(PIC:\s*([^)]+)\)\s+berdasarkan\s+hasil\s+Asset\s+Opname\s+oleh\s+(.+?)\.?$/i;
  const matchOpnameToLocation = trimmed.match(opnameToLocationRegex);
  if (matchOpnameToLocation) {
    const locationRaw = (matchOpnameToLocation[1] || '').trim() || '-';
    const picRaw = matchOpnameToLocation[2].trim();
    const adminRaw = matchOpnameToLocation[3].trim() || (actorName || '').trim() || 'Admin';
    const effectiveType = (typeLabel || '').trim() || (isAssignment ? 'Assignment (LT)' : 'Borrowing');

    const locationSpan = `<span class="font-bold text-foreground">${locationRaw}</span>`;
    const picSpan = `<span class="font-bold text-foreground">${picRaw}</span>`;
    const adminSpan = `<span class="font-bold text-foreground">${adminRaw}</span>`;

    return {
      title: t('fulfillment.opnameTransferCompletedTitle', { type: effectiveType }),
      description: t('fulfillment.opnameTransferToLocationCompletedDesc', {
        type: effectiveType,
        location: locationSpan,
        pic: picSpan,
        admin: adminSpan,
      }),
    };
  }

  // 1. Finish All Manual Borrowing / Assignment
  // Examples:
  // - "Seluruh peminjaman diselesaikan secara manual oleh Admin Alice di Ruang IFS."
  // - "Seluruh assignment diselesaikan secara manual oleh Admin Alice di Ruang IFS."
  // - "Seluruh assignment diselesaikan secara manual oleh Admin Alice." (migrated historical assignment)
  // - "Seluruh peminjaman diselesaikan secara manual oleh Admin di Ruang IFS. Seluruh aset berstatus Tersedia."
  const finishAllRegex = /^Seluruh\s+(peminjaman|penugasan|assignment)\s+diselesaikan\s+secara\s+manual\s+oleh\s+Admin(?:\s+(?!di\s)([^.\n]+?))?(?:\s+di\s+([^.\n]+?))?(?:\.\s*Seluruh aset berstatus (?:tersedia|Tersedia)|\.|$)/i;
  const matchAll = trimmed.match(finishAllRegex);
  if (matchAll) {
    const actionWord = matchAll[1].toLowerCase();
    const isAssign = isAssignment || actionWord === 'penugasan' || actionWord === 'assignment';
    const adminRaw = (matchAll[2] || '').trim() || 'Admin';
    const locationRaw = (matchAll[3] || '').trim();

    const nameSpan = `<span class="font-bold text-foreground">${adminRaw}</span>`;
    const locSpan = locationRaw ? `<span class="font-bold text-foreground">${locationRaw}</span>` : '';

    const description = locationRaw
      ? (isAssign
          ? t('fulfillment.allAssignmentFinishedNote', { name: nameSpan, location: locSpan })
          : t('fulfillment.allBorrowingFinishedNote', { name: nameSpan, location: locSpan }))
      : (isAssign
          ? t('fulfillment.allAssignmentFinishedNoLocationNote', { name: nameSpan })
          : t('fulfillment.allBorrowingFinishedNoLocationNote', { name: nameSpan }));

    return {
      title: isAssign
        ? t('fulfillment.manualAssignmentCompleted')
        : t('fulfillment.manualBorrowingCompleted'),
      description,
    };
  }

  // 2. Finish Single Asset Manual Borrowing / Assignment
  // Examples:
  // - "Peminjaman aset AST-FIN-1 diselesaikan oleh Admin Alice di Ruang Server."
  // - "Assignment aset AST-FIN-1 diselesaikan oleh Admin Alice di Ruang Server."
  // - "Peminjaman aset AST-FIN-1 diselesaikan oleh Admin di Ruang Server. Aset berstatus Tersedia."
  const finishAssetRegex = /^(Peminjaman|Penugasan|Assignment)\s+aset\s+([^.\n]+?)\s+diselesaikan\s+oleh\s+Admin(?:\s+([^.\n]+?))?\s+di\s+([^.\n]+?)(?:\.\s*(?:Seluruh\s+)?aset\s+(?:telah\s+)?berstatus Tersedia|\.|$)/i;
  const matchAsset = trimmed.match(finishAssetRegex);
  if (matchAsset) {
    const actionWord = matchAsset[1].toLowerCase();
    const isAssign = isAssignment || actionWord === 'penugasan' || actionWord === 'assignment';
    const assetCode = matchAsset[2].trim();
    const adminRaw = (matchAsset[3] || '').trim() || 'Admin';
    const locationRaw = (matchAsset[4] || '').trim();

    const codeSpan = `<span class="font-bold text-foreground">${assetCode}</span>`;
    const nameSpan = `<span class="font-bold text-foreground">${adminRaw}</span>`;
    const locSpan = locationRaw ? `<span class="font-bold text-foreground">${locationRaw}</span>` : '';

    return {
      title: t('fulfillment.manualAssetReturnCompleted'),
      description: isAssign
        ? t('fulfillment.assetAssignmentFinishedNote', { code: codeSpan, name: nameSpan, location: locSpan })
        : t('fulfillment.assetBorrowingFinishedNote', { code: codeSpan, name: nameSpan, location: locSpan }),
    };
  }

  // 3. Initial Manual Confirmation Logs
  if (trimmed.includes('Peminjaman manual (ST) dikonfirmasi oleh Admin')) {
    return {
      title: t('fulfillment.confirmed'),
      description: t('fulfillment.manualStConfirmedNote'),
    };
  }
  if (trimmed.includes('Peminjaman (sewa) manual dikonfirmasi oleh Admin')) {
    return {
      title: t('fulfillment.confirmed'),
      description: t('fulfillment.manualRentConfirmedNote'),
    };
  }
  if (trimmed.includes('Assignment manual (LT) dikonfirmasi oleh Admin')) {
    return {
      title: t('fulfillment.confirmed'),
      description: t('fulfillment.manualLtConfirmedNote'),
    };
  }
  if (trimmed.includes('Permintaan manual habis pakai dikonfirmasi oleh Admin')) {
    return {
      title: t('fulfillment.confirmed'),
      description: t('fulfillment.manualConsumableConfirmedNote'),
    };
  }

  // 4. Return Confirmation
  if (trimmed.startsWith('Pengembalian aset dikonfirmasi oleh Admin')) {
    return {
      title: t('fulfillment.returnCompleted'),
      description: t('fulfillment.returnConfirmedStorageNote'),
    };
  }

  return null;
}
