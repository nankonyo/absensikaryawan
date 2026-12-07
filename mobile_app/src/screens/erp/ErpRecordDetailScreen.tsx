import React, { useCallback, useEffect, useState } from 'react';
import { ActivityIndicator, StyleSheet, Text, TouchableOpacity, View } from 'react-native';
import { RouteProp, useRoute } from '@react-navigation/native';
import { Ionicons } from '@expo/vector-icons';
import { Screen } from '../../components/Screen';
import { Card } from '../../components/ui';
import { erpApi, ErpRecordDetail } from '../../api/endpoints';
import { apiMessage } from '../../api/client';
import { colors, radius, spacing } from '../../theme';
import type { MoreStackParamList } from '../../navigation/types';

export const ErpRecordDetailScreen = () => {
  const route = useRoute<RouteProp<MoreStackParamList, 'ErpRecordDetail'>>();
  const { moduleKey, pageKey, recordId, title } = route.params;
  const [record, setRecord] = useState<ErpRecordDetail | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);

  const load = useCallback(async () => {
    setLoading(true);
    setError(null);

    try {
      const response = await erpApi.record(moduleKey, pageKey, recordId);
      setRecord(response.data.data);
    } catch (err) {
      setError(apiMessage(err, 'Gagal memuat detail.'));
    } finally {
      setLoading(false);
    }
  }, [moduleKey, pageKey, recordId]);

  useEffect(() => {
    load();
  }, [load]);

  return (
    <Screen back>
      <View>
        <Text style={styles.muted}>{moduleKey.toUpperCase()}</Text>
        <Text style={styles.title} numberOfLines={2}>{record?.title ?? title}</Text>
        {record ? <Text style={styles.code}>{record.code}</Text> : null}
      </View>

      {error ? (
        <View style={styles.error}>
          <Ionicons name="alert-circle-outline" size={16} color={colors.danger} />
          <Text style={styles.errorText}>{error}</Text>
          <TouchableOpacity onPress={load}><Text style={styles.retry}>Coba lagi</Text></TouchableOpacity>
        </View>
      ) : null}

      {loading ? (
        <View style={styles.center}><ActivityIndicator size="large" color={colors.primary} /></View>
      ) : record ? (
        <View style={{ gap: spacing.md }}>
          <Card style={{ gap: spacing.sm }}>
            <View style={styles.statusRow}>
              <Text style={styles.statusLabel}>Status</Text>
              <View style={styles.statusChip}><Text style={styles.statusText}>{record.status_label}</Text></View>
            </View>
            <View style={styles.statusRow}>
              <Text style={styles.statusLabel}>Dibuat</Text>
              <Text style={styles.statusValue}>{record.created_at}</Text>
            </View>
            <View style={styles.statusRow}>
              <Text style={styles.statusLabel}>Diubah</Text>
              <Text style={styles.statusValue}>{record.updated_at}</Text>
            </View>
          </Card>

          <Card style={{ gap: spacing.sm }}>
            {record.fields.map((field) => (
              <View key={field.name} style={styles.fieldRow}>
                <Text style={styles.fieldLabel}>{field.label}</Text>
                <Text style={styles.fieldValue}>{field.value || '-'}</Text>
              </View>
            ))}
          </Card>
        </View>
      ) : null}
    </Screen>
  );
};

const styles = StyleSheet.create({
  title: { fontSize: 22, fontWeight: '800', color: colors.text },
  muted: { fontSize: 11, color: colors.muted, fontWeight: '700', textTransform: 'uppercase', letterSpacing: 0.4 },
  code: { fontSize: 11, color: colors.subtle, marginTop: 2 },
  center: { alignItems: 'center', justifyContent: 'center', paddingVertical: spacing.xl },
  error: {
    flexDirection: 'row', alignItems: 'center', gap: 6, borderRadius: radius.md,
    borderWidth: 1, borderColor: colors.dangerSoft, backgroundColor: colors.dangerSoft, padding: spacing.md,
  },
  errorText: { flex: 1, fontSize: 12, color: colors.danger, fontWeight: '600' },
  retry: { fontSize: 12, fontWeight: '800', color: colors.danger },
  statusRow: { flexDirection: 'row', alignItems: 'center', justifyContent: 'space-between', gap: spacing.sm },
  statusLabel: { fontSize: 12, color: colors.muted, fontWeight: '600' },
  statusValue: { fontSize: 12, color: colors.text, fontWeight: '700' },
  statusChip: { backgroundColor: colors.primarySoft, borderRadius: radius.full, paddingHorizontal: 10, paddingVertical: 3 },
  statusText: { fontSize: 11, fontWeight: '800', color: colors.primary },
  fieldRow: { gap: 2 },
  fieldLabel: { fontSize: 10, color: colors.muted, fontWeight: '700', textTransform: 'uppercase', letterSpacing: 0.3 },
  fieldValue: { fontSize: 13, color: colors.text },
});
