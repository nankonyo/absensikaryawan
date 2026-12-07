import React, { useCallback, useEffect, useState } from 'react';
import { ActivityIndicator, ScrollView, StyleSheet, Text, TouchableOpacity, View } from 'react-native';
import { Ionicons } from '@expo/vector-icons';
import { Screen } from '../../components/Screen';
import { Card } from '../../components/ui';
import { erpApi } from '../../api/endpoints';
import { apiMessage } from '../../api/client';
import { colors, radius, spacing } from '../../theme';

export const ErpGuideScreen = () => {
  const [guide, setGuide] = useState<any>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState<string | null>(null);
  const [expanded, setExpanded] = useState<Record<string, boolean>>({});

  const load = useCallback(async () => {
    setLoading(true);
    setError(null);

    try {
      const response = await erpApi.guide();
      setGuide(response.data.data);
    } catch (err) {
      setError(apiMessage(err, 'Gagal memuat penjelasan aplikasi.'));
    } finally {
      setLoading(false);
    }
  }, []);

  useEffect(() => {
    load();
  }, [load]);

  const toggle = (key: string) => setExpanded((current) => ({ ...current, [key]: !current[key] }));

  return (
    <Screen back>
      <View>
        <Text style={styles.muted}>Penjelasan Aplikasi</Text>
        <Text style={styles.title}>Cara Kerja Aplikasi</Text>
        <Text style={styles.description}>
          Alur dari dashboard sampai akhir, verifikasi/approval, role, dan langkah klik tiap modul.
        </Text>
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
      ) : guide ? (
        <ScrollView style={{ flex: 1 }} contentContainerStyle={{ gap: spacing.md, paddingBottom: spacing.xl }}>
          <Card style={{ gap: spacing.sm }}>
            <Text style={styles.sectionTitle}>Alur Utama</Text>
            {(guide.flow ?? []).map((step: any, index: number) => (
              <View key={index} style={styles.flowItem}>
                <View style={styles.numberCircle}><Text style={styles.numberText}>{index + 1}</Text></View>
                <View style={{ flex: 1 }}>
                  <Text style={styles.flowTitle}>{step.title}</Text>
                  <Text style={styles.flowActor}>{step.actor}</Text>
                  <Text style={styles.flowText}>{step.action}</Text>
                  <Text style={styles.flowResult}>Hasil: {step.result}</Text>
                </View>
              </View>
            ))}
          </Card>

          <Card style={{ gap: spacing.sm }}>
            <Text style={styles.sectionTitle}>Role & Tanggung Jawab</Text>
            {Object.entries(guide.roles ?? {}).map(([role, description]) => (
              <View key={role} style={styles.roleRow}>
                <Text style={styles.roleName}>{role}</Text>
                <Text style={styles.roleDesc}>{String(description)}</Text>
              </View>
            ))}
          </Card>

          <View style={{ gap: spacing.sm }}>
            <Text style={styles.sectionTitle}>Langkah per Modul</Text>
            {Object.entries(guide.modules ?? {}).map(([key, entry]: [string, any]) => (
              <Card key={key} style={{ padding: 0, overflow: 'hidden' }}>
                <TouchableOpacity style={styles.accordionHeader} onPress={() => toggle(key)}>
                  <View style={{ flex: 1 }}>
                    <Text style={styles.accordionTitle}>{entry.label}</Text>
                    <Text style={styles.accordionDesc}>{entry.description}</Text>
                  </View>
                  <Ionicons name={expanded[key] ? 'chevron-up' : 'chevron-down'} size={18} color={colors.subtle} />
                </TouchableOpacity>

                {expanded[key] ? (
                  <View style={styles.stepsWrap}>
                    {(entry.steps ?? []).map((step: any, index: number) => (
                      <View key={index} style={styles.stepItem}>
                        <Text style={styles.stepNumber}>{index + 1}</Text>
                        <View style={{ flex: 1 }}>
                          <Text style={styles.stepMenu}>{step.menu} <Text style={styles.stepRole}>• {step.role}</Text></Text>
                          <Text style={styles.stepClick}>Klik: {step.click}</Text>
                          <Text style={styles.stepText}>{step.action}</Text>
                          <Text style={styles.stepResult}>Hasil: {step.result}</Text>
                        </View>
                      </View>
                    ))}
                  </View>
                ) : null}
              </Card>
            ))}
          </View>

          <Card style={{ gap: spacing.sm }}>
            <Text style={styles.sectionTitle}>Aplikasi Mobile</Text>
            {(guide.mobile ?? []).map((step: any, index: number) => (
              <View key={index} style={styles.mobileItem}>
                <Text style={styles.mobileScreen}>{step.screen}</Text>
                <Text style={styles.mobileRole}>{step.role}</Text>
                <Text style={styles.mobileText}>{step.action}</Text>
                <Text style={styles.mobileResult}>Hasil: {step.result}</Text>
              </View>
            ))}
          </Card>
        </ScrollView>
      ) : null}
    </Screen>
  );
};

const styles = StyleSheet.create({
  title: { fontSize: 22, fontWeight: '800', color: colors.text },
  muted: { fontSize: 11, color: colors.muted, fontWeight: '700', textTransform: 'uppercase', letterSpacing: 0.4 },
  description: { fontSize: 12, color: colors.muted, marginTop: 2 },
  center: { alignItems: 'center', justifyContent: 'center', paddingVertical: spacing.xl },
  error: {
    flexDirection: 'row', alignItems: 'center', gap: 6, borderRadius: radius.md,
    borderWidth: 1, borderColor: colors.dangerSoft, backgroundColor: colors.dangerSoft, padding: spacing.md,
  },
  errorText: { flex: 1, fontSize: 12, color: colors.danger, fontWeight: '600' },
  retry: { fontSize: 12, fontWeight: '800', color: colors.danger },
  sectionTitle: { fontSize: 14, fontWeight: '800', color: colors.text },
  flowItem: { flexDirection: 'row', gap: spacing.sm, paddingVertical: 4 },
  numberCircle: { width: 22, height: 22, borderRadius: 11, backgroundColor: colors.primary, alignItems: 'center', justifyContent: 'center' },
  numberText: { fontSize: 11, fontWeight: '800', color: '#fff' },
  flowTitle: { fontSize: 12, fontWeight: '800', color: colors.text },
  flowActor: { fontSize: 10, color: colors.primary, fontWeight: '700', marginTop: 1 },
  flowText: { fontSize: 11, color: colors.muted, marginTop: 1 },
  flowResult: { fontSize: 11, color: colors.text, marginTop: 1 },
  roleRow: { borderTopWidth: 1, borderTopColor: colors.border, paddingTop: spacing.sm, gap: 1 },
  roleName: { fontSize: 12, fontWeight: '800', color: colors.text },
  roleDesc: { fontSize: 11, color: colors.muted },
  accordionHeader: { flexDirection: 'row', alignItems: 'center', gap: spacing.sm, padding: spacing.md },
  accordionTitle: { fontSize: 13, fontWeight: '800', color: colors.text },
  accordionDesc: { fontSize: 11, color: colors.muted, marginTop: 1 },
  stepsWrap: { borderTopWidth: 1, borderTopColor: colors.border, padding: spacing.md, gap: spacing.sm },
  stepItem: { flexDirection: 'row', gap: spacing.sm },
  stepNumber: { width: 18, fontSize: 11, fontWeight: '800', color: colors.primary },
  stepMenu: { fontSize: 12, fontWeight: '800', color: colors.text },
  stepRole: { fontSize: 10, fontWeight: '600', color: colors.muted },
  stepClick: { fontSize: 11, color: colors.primary, marginTop: 1 },
  stepText: { fontSize: 11, color: colors.muted, marginTop: 1 },
  stepResult: { fontSize: 11, color: colors.text, marginTop: 1 },
  mobileItem: { borderTopWidth: 1, borderTopColor: colors.border, paddingTop: spacing.sm, gap: 1 },
  mobileScreen: { fontSize: 12, fontWeight: '800', color: colors.text },
  mobileRole: { fontSize: 10, color: colors.primary, fontWeight: '700' },
  mobileText: { fontSize: 11, color: colors.muted },
  mobileResult: { fontSize: 11, color: colors.text },
});
