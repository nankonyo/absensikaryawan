import React, { useCallback, useEffect, useState } from 'react';
import { ActivityIndicator, RefreshControl, ScrollView, StyleSheet, Text, TouchableOpacity, View } from 'react-native';
import { RouteProp, useNavigation, useRoute } from '@react-navigation/native';
import { Ionicons } from '@expo/vector-icons';
import { Screen } from '../../components/Screen';
import { Card } from '../../components/ui';
import { erpApi, ErpModule } from '../../api/endpoints';
import { apiMessage } from '../../api/client';
import { colors, radius, spacing } from '../../theme';
import { formatLabel } from '../../utils/labels';
import type { MoreStackParamList } from '../../navigation/types';

export const ErpModuleHomeScreen = () => {
  const route = useRoute<RouteProp<MoreStackParamList, 'ErpModuleHome'>>();
  const navigation = useNavigation<any>();
  const { moduleKey, title } = route.params;
  const [module, setModule] = useState<ErpModule | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);

  const load = useCallback(async () => {
    setLoading(true);
    setError(null);

    try {
      const response = await erpApi.module(moduleKey);
      setModule(response.data.data);
    } catch (err) {
      setError(apiMessage(err, 'Gagal memuat ringkasan modul.'));
    } finally {
      setLoading(false);
    }
  }, [moduleKey]);

  useEffect(() => {
    load();
  }, [load]);

  const summary = module?.summary;

  return (
    <Screen back>
      <View>
        <Text style={styles.muted}>Modul ERP</Text>
        <Text style={styles.title}>{title}</Text>
        <Text style={styles.description}>{module?.description ?? ''}</Text>
      </View>

      {error ? (
        <View style={styles.error}>
          <Ionicons name="alert-circle-outline" size={16} color={colors.danger} />
          <Text style={styles.errorText}>{error}</Text>
          <TouchableOpacity onPress={load}><Text style={styles.retry}>Coba lagi</Text></TouchableOpacity>
        </View>
      ) : null}

      {loading ? (
        <View style={styles.center}><ActivityIndicator size="large" color={colors.primary} /><Text style={styles.muted}>Memuat...</Text></View>
      ) : (
        <ScrollView
          style={{ flex: 1 }}
          contentContainerStyle={{ gap: spacing.md, paddingBottom: spacing.xl }}
          refreshControl={<RefreshControl refreshing={false} onRefresh={load} />}
        >
          <View style={styles.summaryRow}>
            <Card style={styles.summaryCard}>
              <Text style={styles.summaryLabel}>Total Data</Text>
              <Text style={styles.summaryValue}>{summary?.total ?? 0}</Text>
            </Card>
            <Card style={styles.summaryCard}>
              <Text style={styles.summaryLabel}>Halaman</Text>
              <Text style={styles.summaryValue}>{module?.pages.length ?? 0}</Text>
            </Card>
          </View>

          {summary && Object.keys(summary.status_counts).length > 0 ? (
            <Card style={{ gap: spacing.sm }}>
              <Text style={styles.sectionTitle}>Status</Text>
              <View style={styles.wrap}>
                {Object.entries(summary.status_counts).map(([status, total]) => (
                  <View key={status} style={styles.statusChip}>
                    <Text style={styles.statusLabel}>{formatLabel(status)}</Text>
                    <Text style={styles.statusValue}>{total}</Text>
                  </View>
                ))}
              </View>
            </Card>
          ) : null}

          <Card style={{ padding: 0, overflow: 'hidden' }}>
            {module?.pages.map((page, index) => (
              <TouchableOpacity
                key={page.key}
                style={[styles.pageItem, index > 0 && styles.pageBorder]}
                onPress={() => navigation.navigate('ErpRecords', { moduleKey, pageKey: page.key, title: page.title })}
              >
                <View style={{ flex: 1 }}>
                  <Text style={styles.pageTitle}>{page.title}</Text>
                  <Text style={styles.pageSubtitle}>{page.readonly ? 'Ringkasan / laporan' : 'Daftar data'}</Text>
                </View>
                <View style={styles.countBadge}>
                  <Text style={styles.countText}>{summary?.page_counts?.[page.key] ?? 0}</Text>
                </View>
                <Ionicons name="chevron-forward" size={16} color={colors.subtle} />
              </TouchableOpacity>
            ))}
          </Card>
        </ScrollView>
      )}
    </Screen>
  );
};

const styles = StyleSheet.create({
  title: { fontSize: 22, fontWeight: '800', color: colors.text },
  muted: { fontSize: 11, color: colors.muted, textTransform: 'uppercase', fontWeight: '700', letterSpacing: 0.4 },
  description: { fontSize: 12, color: colors.muted, marginTop: 2 },
  center: { alignItems: 'center', justifyContent: 'center', paddingVertical: spacing.xl, gap: spacing.sm },
  error: {
    flexDirection: 'row', alignItems: 'center', gap: 6, borderRadius: radius.md,
    borderWidth: 1, borderColor: colors.dangerSoft, backgroundColor: colors.dangerSoft, padding: spacing.md,
  },
  errorText: { flex: 1, fontSize: 12, color: colors.danger, fontWeight: '600' },
  retry: { fontSize: 12, fontWeight: '800', color: colors.danger },
  summaryRow: { flexDirection: 'row', gap: spacing.md },
  summaryCard: { flex: 1, padding: spacing.md },
  summaryLabel: { fontSize: 11, color: colors.muted, fontWeight: '600' },
  summaryValue: { fontSize: 22, fontWeight: '800', color: colors.text, marginTop: 2 },
  sectionTitle: { fontSize: 13, fontWeight: '800', color: colors.text },
  wrap: { flexDirection: 'row', flexWrap: 'wrap', gap: spacing.sm },
  statusChip: {
    flexDirection: 'row', alignItems: 'center', gap: 6, borderRadius: radius.full,
    backgroundColor: colors.bg, borderWidth: 1, borderColor: colors.border, paddingHorizontal: 10, paddingVertical: 4,
  },
  statusLabel: { fontSize: 11, color: colors.muted, fontWeight: '600' },
  statusValue: { fontSize: 11, color: colors.text, fontWeight: '800' },
  pageItem: { flexDirection: 'row', alignItems: 'center', gap: spacing.sm, padding: spacing.md },
  pageBorder: { borderTopWidth: 1, borderTopColor: colors.border },
  pageTitle: { fontSize: 13, fontWeight: '700', color: colors.text },
  pageSubtitle: { fontSize: 11, color: colors.muted, marginTop: 1 },
  countBadge: { minWidth: 26, paddingHorizontal: 6, paddingVertical: 2, borderRadius: radius.full, backgroundColor: colors.bg, alignItems: 'center' },
  countText: { fontSize: 11, fontWeight: '800', color: colors.muted },
});
