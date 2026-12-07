import React, { useCallback, useEffect, useState } from 'react';
import { ActivityIndicator, StyleSheet, Text, TextInput, TouchableOpacity, View } from 'react-native';
import { RouteProp, useNavigation, useRoute } from '@react-navigation/native';
import { Ionicons } from '@expo/vector-icons';
import { Screen } from '../../components/Screen';
import { Card } from '../../components/ui';
import { erpApi, ErpRecord } from '../../api/endpoints';
import { apiMessage } from '../../api/client';
import { colors, radius, spacing } from '../../theme';
import { formatLabel } from '../../utils/labels';
import type { MoreStackParamList } from '../../navigation/types';

export const ErpRecordsScreen = () => {
  const route = useRoute<RouteProp<MoreStackParamList, 'ErpRecords'>>();
  const navigation = useNavigation<any>();
  const { moduleKey, pageKey, title } = route.params;
  const [payload, setPayload] = useState<any>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [search, setSearch] = useState('');
  const [page, setPage] = useState(1);

  const load = useCallback(async (targetPage = page, q = search) => {
    setLoading(true);
    setError(null);

    try {
      const response = await erpApi.records(moduleKey, pageKey, { q: q || undefined, page: targetPage });
      setPayload(response.data.data);
    } catch (err) {
      setError(apiMessage(err, 'Gagal memuat data.'));
    } finally {
      setLoading(false);
    }
  }, [moduleKey, pageKey, page, search]);

  useEffect(() => {
    load(1, '');
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [moduleKey, pageKey]);

  const records: ErpRecord[] = Array.isArray(payload?.data) ? payload.data : [];
  const meta = payload?.meta;
  const analyticsMode = payload && !Array.isArray(payload.data);

  return (
    <Screen back>
      <View>
        <Text style={styles.muted}>{moduleKey.toUpperCase()}</Text>
        <Text style={styles.title}>{title}</Text>
      </View>

      {error ? (
        <View style={styles.error}>
          <Ionicons name="alert-circle-outline" size={16} color={colors.danger} />
          <Text style={styles.errorText}>{error}</Text>
          <TouchableOpacity onPress={() => load(page, search)}><Text style={styles.retry}>Coba lagi</Text></TouchableOpacity>
        </View>
      ) : null}

      {!analyticsMode ? (
        <View style={styles.searchRow}>
          <TextInput
            value={search}
            onChangeText={setSearch}
            placeholder="Cari kode atau judul..."
            placeholderTextColor={colors.subtle}
            style={styles.searchInput}
            returnKeyType="search"
            onSubmitEditing={() => {
              setPage(1);
              load(1, search);
            }}
          />
          <TouchableOpacity
            style={styles.searchButton}
            onPress={() => {
              setPage(1);
              load(1, search);
            }}
          >
            <Ionicons name="search" size={18} color="#fff" />
          </TouchableOpacity>
        </View>
      ) : null}

      {loading ? (
        <View style={styles.center}><ActivityIndicator size="large" color={colors.primary} /><Text style={styles.muted}>Memuat data...</Text></View>
      ) : analyticsMode ? (
        <View style={{ gap: spacing.md }}>
          <Card style={{ padding: spacing.md }}>
            <Text style={styles.summaryLabel}>Total Data</Text>
            <Text style={styles.summaryValue}>{payload.total ?? 0}</Text>
          </Card>

          {payload.status_counts && Object.keys(payload.status_counts).length > 0 ? (
            <Card style={{ gap: spacing.sm }}>
              <Text style={styles.sectionTitle}>Status</Text>
              <View style={styles.wrap}>
                {Object.entries(payload.status_counts).map(([status, total]) => (
                  <View key={status} style={styles.statusChip}>
                    <Text style={styles.statusLabel}>{formatLabel(status)}</Text>
                    <Text style={styles.statusValue}>{String(total)}</Text>
                  </View>
                ))}
              </View>
            </Card>
          ) : null}

          {Array.isArray(payload.domains) ? (
            <Card style={{ padding: 0, overflow: 'hidden' }}>
              {payload.domains.map((domain: any, index: number) => (
                <View key={domain.key} style={[styles.recordItem, index > 0 && styles.recordBorder]}>
                  <Text style={styles.recordTitle}>{domain.label}</Text>
                  <Text style={styles.countText}>{domain.total}</Text>
                </View>
              ))}
            </Card>
          ) : null}
        </View>
      ) : (
        <View style={{ gap: spacing.sm }}>
          {records.length === 0 ? (
            <Card><Text style={styles.empty}>Belum ada data.</Text></Card>
          ) : (
            records.map((record) => (
              <TouchableOpacity
                key={record.id}
                style={styles.recordCard}
                activeOpacity={0.8}
                onPress={() => navigation.navigate('ErpRecordDetail', {
                  moduleKey,
                  pageKey,
                  recordId: record.id,
                  title: record.title ?? record.code ?? 'Detail',
                })}
              >
                <View style={styles.recordHeader}>
                  <View style={{ flex: 1 }}>
                    <Text style={styles.recordTitle} numberOfLines={1}>{record.title ?? record.code}</Text>
                    <Text style={styles.recordCode}>{record.code}</Text>
                  </View>
                  <View style={styles.statusChipSmall}>
                    <Text style={styles.statusSmallText}>{record.status_label}</Text>
                  </View>
                </View>

                {record.columns.filter((column) => column.name !== 'status').slice(0, 3).map((column) => (
                  <View key={column.name} style={styles.columnRow}>
                    <Text style={styles.columnLabel}>{column.label}</Text>
                    <Text style={styles.columnValue} numberOfLines={1}>{column.value || '-'}</Text>
                  </View>
                ))}

                <Text style={styles.createdAt}>{record.created_at}</Text>
              </TouchableOpacity>
            ))
          )}

          {meta && meta.last_page > 1 ? (
            <View style={styles.pagination}>
              <TouchableOpacity
                disabled={page <= 1}
                onPress={() => { const next = page - 1; setPage(next); load(next, search); }}
                style={[styles.pageButton, page <= 1 && styles.pageButtonDisabled]}
              >
                <Text style={styles.pageButtonText}>Sebelumnya</Text>
              </TouchableOpacity>
              <Text style={styles.pageInfo}>{meta.current_page} / {meta.last_page}</Text>
              <TouchableOpacity
                disabled={page >= meta.last_page}
                onPress={() => { const next = page + 1; setPage(next); load(next, search); }}
                style={[styles.pageButton, page >= meta.last_page && styles.pageButtonDisabled]}
              >
                <Text style={styles.pageButtonText}>Berikutnya</Text>
              </TouchableOpacity>
            </View>
          ) : null}
        </View>
      )}
    </Screen>
  );
};

const styles = StyleSheet.create({
  title: { fontSize: 22, fontWeight: '800', color: colors.text },
  muted: { fontSize: 11, color: colors.muted, fontWeight: '700', textTransform: 'uppercase', letterSpacing: 0.4 },
  center: { alignItems: 'center', justifyContent: 'center', paddingVertical: spacing.xl, gap: spacing.sm },
  error: {
    flexDirection: 'row', alignItems: 'center', gap: 6, borderRadius: radius.md,
    borderWidth: 1, borderColor: colors.dangerSoft, backgroundColor: colors.dangerSoft, padding: spacing.md,
  },
  errorText: { flex: 1, fontSize: 12, color: colors.danger, fontWeight: '600' },
  retry: { fontSize: 12, fontWeight: '800', color: colors.danger },
  searchRow: { flexDirection: 'row', gap: spacing.sm },
  searchInput: {
    flex: 1, backgroundColor: colors.card, borderWidth: 1, borderColor: colors.border,
    borderRadius: radius.md, paddingHorizontal: spacing.md, paddingVertical: 10, fontSize: 13, color: colors.text,
  },
  searchButton: { width: 44, alignItems: 'center', justifyContent: 'center', borderRadius: radius.md, backgroundColor: colors.primary },
  recordCard: {
    backgroundColor: colors.card, borderWidth: 1, borderColor: colors.border,
    borderRadius: radius.lg, padding: spacing.md, gap: 4,
  },
  recordHeader: { flexDirection: 'row', alignItems: 'flex-start', gap: spacing.sm },
  recordTitle: { fontSize: 13, fontWeight: '800', color: colors.text },
  recordCode: { fontSize: 10, color: colors.subtle, marginTop: 1 },
  statusChipSmall: { backgroundColor: colors.primarySoft, borderRadius: radius.full, paddingHorizontal: 8, paddingVertical: 2 },
  statusSmallText: { fontSize: 10, fontWeight: '700', color: colors.primary },
  columnRow: { flexDirection: 'row', justifyContent: 'space-between', gap: spacing.sm },
  columnLabel: { fontSize: 11, color: colors.muted },
  columnValue: { flex: 1, textAlign: 'right', fontSize: 11, color: colors.text, fontWeight: '600' },
  createdAt: { fontSize: 10, color: colors.subtle, marginTop: 2 },
  empty: { fontSize: 13, color: colors.muted, textAlign: 'center' },
  pagination: { flexDirection: 'row', alignItems: 'center', justifyContent: 'space-between', marginTop: spacing.sm },
  pageButton: { borderRadius: radius.md, backgroundColor: colors.card, borderWidth: 1, borderColor: colors.border, paddingHorizontal: spacing.md, paddingVertical: 8 },
  pageButtonDisabled: { opacity: 0.4 },
  pageButtonText: { fontSize: 11, fontWeight: '700', color: colors.text },
  pageInfo: { fontSize: 11, fontWeight: '700', color: colors.muted },
  summaryLabel: { fontSize: 11, color: colors.muted, fontWeight: '600' },
  summaryValue: { fontSize: 24, fontWeight: '800', color: colors.text, marginTop: 2 },
  sectionTitle: { fontSize: 13, fontWeight: '800', color: colors.text },
  wrap: { flexDirection: 'row', flexWrap: 'wrap', gap: spacing.sm },
  statusChip: {
    flexDirection: 'row', alignItems: 'center', gap: 6, borderRadius: radius.full,
    backgroundColor: colors.bg, borderWidth: 1, borderColor: colors.border, paddingHorizontal: 10, paddingVertical: 4,
  },
  statusLabel: { fontSize: 11, color: colors.muted, fontWeight: '600' },
  statusValue: { fontSize: 11, color: colors.text, fontWeight: '800' },
  recordItem: { flexDirection: 'row', justifyContent: 'space-between', padding: spacing.md },
  recordBorder: { borderTopWidth: 1, borderTopColor: colors.border },
  countText: { fontSize: 12, fontWeight: '800', color: colors.muted },
});
