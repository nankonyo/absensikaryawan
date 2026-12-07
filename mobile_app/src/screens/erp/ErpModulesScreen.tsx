import React, { useCallback, useEffect, useState } from 'react';
import { ActivityIndicator, RefreshControl, ScrollView, StyleSheet, Text, TouchableOpacity, View } from 'react-native';
import { useNavigation } from '@react-navigation/native';
import { Ionicons } from '@expo/vector-icons';
import { Screen } from '../../components/Screen';
import { Card } from '../../components/ui';
import { erpApi, ErpModule } from '../../api/endpoints';
import { apiMessage } from '../../api/client';
import { colors, radius, spacing } from '../../theme';

const moduleIcons: Record<string, keyof typeof Ionicons.glyphMap> = {
  asset: 'cube-outline',
  logistics: 'car-outline',
  correspondence: 'mail-outline',
  procurement: 'cart-outline',
  finance: 'cash-outline',
  crm: 'person-add-outline',
  contract: 'document-text-outline',
  helpdesk: 'help-buoy-outline',
  payroll: 'wallet-outline',
  resource: 'time-outline',
  approval: 'checkmark-done-outline',
  analytics: 'bar-chart-outline',
};

export const ErpModulesScreen = () => {
  const navigation = useNavigation<any>();
  const [modules, setModules] = useState<ErpModule[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);

  const load = useCallback(async () => {
    setLoading(true);
    setError(null);

    try {
      const response = await erpApi.modules();
      setModules(response.data.data);
    } catch (err) {
      setError(apiMessage(err, 'Gagal memuat modul ERP.'));
    } finally {
      setLoading(false);
    }
  }, []);

  useEffect(() => {
    load();
  }, [load]);

  return (
    <Screen back>
      <View>
        <Text style={styles.title}>Modul ERP</Text>
        <Text style={styles.muted}>Akses native modul ERP. Bagian absensi tetap memakai layar yang sudah ada.</Text>
      </View>

      <TouchableOpacity
        style={styles.guide}
        onPress={() => navigation.navigate('ErpGuide')}
        activeOpacity={0.8}
      >
        <View style={styles.guideIcon}>
          <Ionicons name="help-circle-outline" size={20} color="#fff" />
        </View>
        <View style={{ flex: 1 }}>
          <Text style={styles.guideTitle}>Penjelasan Aplikasi</Text>
          <Text style={styles.guideDescription}>Alur approval, role, dan langkah klik per modul.</Text>
        </View>
        <Ionicons name="chevron-forward" size={16} color="rgba(255,255,255,0.8)" />
      </TouchableOpacity>

      {error ? (
        <View style={styles.error}>
          <Ionicons name="alert-circle-outline" size={16} color={colors.danger} />
          <Text style={styles.errorText}>{error}</Text>
          <TouchableOpacity onPress={load}>
            <Text style={styles.retry}>Coba lagi</Text>
          </TouchableOpacity>
        </View>
      ) : null}

      {loading ? (
        <View style={styles.center}>
          <ActivityIndicator size="large" color={colors.primary} />
          <Text style={styles.muted}>Memuat modul...</Text>
        </View>
      ) : (
        <ScrollView
          style={{ flex: 1 }}
          contentContainerStyle={{ gap: spacing.sm, paddingBottom: spacing.xl }}
          refreshControl={<RefreshControl refreshing={false} onRefresh={load} />}
        >
          {modules.map((item) => (
            <TouchableOpacity
              key={item.key}
              style={styles.card}
              activeOpacity={0.8}
              onPress={() => navigation.navigate('ErpModuleHome', { moduleKey: item.key, title: item.label })}
            >
              <View style={[styles.iconWrap, { backgroundColor: item.color + '1A' }]}>
                <Ionicons name={moduleIcons[item.key] ?? 'apps-outline'} size={20} color={item.color} />
              </View>
              <View style={{ flex: 1 }}>
                <Text style={styles.itemLabel}>{item.label}</Text>
                <Text style={styles.itemDescription}>{item.description}</Text>
              </View>
              <Ionicons name="chevron-forward" size={16} color={colors.subtle} />
            </TouchableOpacity>
          ))}
        </ScrollView>
      )}
    </Screen>
  );
};

const styles = StyleSheet.create({
  title: { fontSize: 22, fontWeight: '800', color: colors.text },
  muted: { fontSize: 12, color: colors.muted, marginTop: 2 },
  guide: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: spacing.md,
    backgroundColor: colors.primary,
    borderRadius: radius.lg,
    padding: spacing.md,
  },
  guideIcon: {
    width: 38,
    height: 38,
    borderRadius: radius.md,
    alignItems: 'center',
    justifyContent: 'center',
    backgroundColor: 'rgba(255,255,255,0.2)',
  },
  guideTitle: { fontSize: 13, fontWeight: '800', color: '#fff' },
  guideDescription: { fontSize: 11, color: 'rgba(255,255,255,0.85)', marginTop: 1 },
  card: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: spacing.md,
    backgroundColor: colors.card,
    borderRadius: radius.lg,
    borderWidth: 1,
    borderColor: colors.border,
    padding: spacing.md,
  },
  iconWrap: {
    width: 38,
    height: 38,
    borderRadius: radius.md,
    alignItems: 'center',
    justifyContent: 'center',
  },
  itemLabel: { fontSize: 13, fontWeight: '700', color: colors.text },
  itemDescription: { fontSize: 11, color: colors.muted, marginTop: 1 },
  center: { alignItems: 'center', justifyContent: 'center', paddingVertical: spacing.xl, gap: spacing.sm },
  error: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 6,
    borderRadius: radius.md,
    borderWidth: 1,
    borderColor: colors.dangerSoft,
    backgroundColor: colors.dangerSoft,
    padding: spacing.md,
  },
  errorText: { flex: 1, fontSize: 12, color: colors.danger, fontWeight: '600' },
  retry: { fontSize: 12, fontWeight: '800', color: colors.danger },
});
