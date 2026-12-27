
targetScope = 'subscription'

@description('Nama Resource Group KirimCepat')
param resourceGroupName string = 'rg-k13-kirimcepat'

resource resourceGroup 'Microsoft.Resources/resourceGroups@2024-03-01' existing = {
  name: resourceGroupName
}

module kirimcepatInfrastructure './resources.bicep' = {
  name: 'kirimcepat-infrastructure'
  scope: resourceGroup
}
